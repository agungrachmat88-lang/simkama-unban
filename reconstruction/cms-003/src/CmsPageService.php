<?php
declare(strict_types=1);

namespace Simkama\Cms;

use PDO;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationService;
use Simkama\Security\AuthorizationDenied;
use RuntimeException;
use Throwable;

final class CmsPageService
{
    private const SCOPE_TYPE='SYSTEM';
    private const SCOPE_REF_TYPE='SYSTEM';
    private const SCOPE_REF_ID=1;
    private const PAGE_TYPES=['GENERAL','SERVICE','PROFILE','FAQ','NEWS','ANNOUNCEMENT'];
    private const PAGE_ONLY_TYPES=['GENERAL','SERVICE','PROFILE','FAQ'];
    private const EDITORIAL_TYPES=['NEWS','ANNOUNCEMENT'];

    public function __construct(private readonly PDO $pdo, private readonly AuthorizationService $authorization, private readonly AuditLogger $audit) {}
    public static function fromPdo(PDO $pdo):self { return new self($pdo,new AuthorizationService($pdo),new AuditLogger($pdo)); }

    public function createDraft(int $actorId,array $input,?string $ip=null):int
    {
        $d=$this->validate($input);
        $this->authorization->require($actorId,$this->permissionCode($d['page_type'],'CREATE'),self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare("INSERT INTO cms_page(slug,title,summary,body,page_type,category,status,author_user_id,reviewer_user_id,published_at,valid_until,created_at,updated_at) VALUES(:slug,:title,:summary,:body,:type,:category,'DRAFT',:actor,NULL,NULL,:until,NOW(),NOW())");
            $q->execute(['slug'=>$d['slug'],'title'=>$d['title'],'summary'=>$d['summary'],'body'=>$d['body'],'type'=>$d['page_type'],'category'=>$d['category'],'actor'=>$actorId,'until'=>$d['valid_until']]);
            $id=(int)$this->pdo->lastInsertId();
            $this->snapshot($id,$d,'DRAFT',$actorId,'Initial draft');
            $this->audit->record($actorId,$this->eventCode($d['page_type'],'DRAFT_CREATED'),'cms_page',$id,[],$ip);
            $this->pdo->commit(); return $id;
        } catch(Throwable $e) { if($this->pdo->inTransaction())$this->pdo->rollBack(); throw $e; }
    }

    public function updateDraft(int $actorId,int $pageId,array $input,?string $ip=null):void
    {
        if($pageId<1)throw new CmsPageValidation('Invalid page identifier.');
        $d=$this->validate($input); $this->pdo->beginTransaction();
        try {
            $lock=$this->pdo->prepare('SELECT status,page_type FROM cms_page WHERE id=:id FOR UPDATE'); $lock->execute(['id'=>$pageId]); $row=$lock->fetch(PDO::FETCH_ASSOC);
            if(!$row)throw new CmsPageNotFound();
            $existingType=(string)$row['page_type'];
            $this->authorization->require($actorId,$this->permissionCode($existingType,'EDIT'),self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
            if($d['page_type']!==$existingType)throw new CmsPageValidation('Content type cannot be changed after creation.');
            if($row['status']!=='DRAFT')throw new CmsPageConflict();
            $q=$this->pdo->prepare("UPDATE cms_page SET slug=:slug,title=:title,summary=:summary,body=:body,category=:category,valid_until=:until,updated_at=NOW() WHERE id=:id AND status='DRAFT'");
            $q->execute(['slug'=>$d['slug'],'title'=>$d['title'],'summary'=>$d['summary'],'body'=>$d['body'],'category'=>$d['category'],'until'=>$d['valid_until'],'id'=>$pageId]);
            if($q->rowCount()!==1)throw new CmsPageConflict();
            $this->snapshot($pageId,$d,'DRAFT',$actorId,'Draft updated');
            $this->audit->record($actorId,$this->eventCode($d['page_type'],'DRAFT_UPDATED'),'cms_page',$pageId,[],$ip);
            $this->pdo->commit();
        } catch(Throwable $e) { if($this->pdo->inTransaction())$this->pdo->rollBack(); throw $e; }
    }

    public function publish(int $actorId,int $pageId,?string $ip=null):void
    {
        if($pageId<1)throw new CmsPageValidation('Invalid page identifier.');
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare('SELECT id,slug,title,summary,body,page_type,category,status,author_user_id,valid_until,CASE WHEN valid_until IS NOT NULL AND valid_until<=NOW() THEN 1 ELSE 0 END AS is_expired FROM cms_page WHERE id=:id FOR UPDATE');
            $q->execute(['id'=>$pageId]); $p=$q->fetch(PDO::FETCH_ASSOC);
            if(!$p)throw new CmsPageNotFound();
            $this->authorization->require($actorId,$this->permissionCode((string)$p['page_type'],'PUBLISH'),self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
            if($p['status']!=='DRAFT')throw new CmsPageConflict();
            if((int)$p['author_user_id']===$actorId)throw new AuthorizationDenied('Self-publication is not allowed.');
            if((int)$p['is_expired']===1)throw new CmsPageValidation('Expiry must be in the future.');
            $u=$this->pdo->prepare("UPDATE cms_page SET status='PUBLISHED',reviewer_user_id=:actor,published_at=NOW(),updated_at=NOW() WHERE id=:id AND status='DRAFT'");
            $u->execute(['actor'=>$actorId,'id'=>$pageId]); if($u->rowCount()!==1)throw new CmsPageConflict();
            $this->snapshot($pageId,['slug'=>$p['slug'],'title'=>$p['title'],'body'=>$p['body'],'summary'=>$p['summary'],'page_type'=>$p['page_type'],'category'=>$p['category'],'valid_until'=>$p['valid_until']],'PUBLISHED',$actorId,'Published');
            $this->audit->record($actorId,$this->eventCode((string)$p['page_type'],'PUBLISHED'),'cms_page',$pageId,[],$ip);
            $this->pdo->commit();
        } catch(Throwable $e) { if($this->pdo->inTransaction())$this->pdo->rollBack(); throw $e; }
    }

    public function preview(int $actorId,int $pageId):array
    {
        $q=$this->pdo->prepare('SELECT id,slug,title,summary,body,page_type,category,status FROM cms_page WHERE id=:id'); $q->execute(['id'=>$pageId]); $p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound();
        $this->authorization->require($actorId,$this->permissionCode((string)$p['page_type'],'PREVIEW'),self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        return $this->normalize($p);
    }

    public function publicBySlug(string $slug):array
    {
        if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug))throw new CmsPageNotFound();
        $q=$this->pdo->prepare("SELECT id,slug,title,summary,body,page_type,category,status,published_at,valid_until,created_at,updated_at FROM cms_page WHERE slug=:slug AND page_type IN ('GENERAL','SERVICE','PROFILE','FAQ') AND status='PUBLISHED' AND published_at<=NOW() AND (valid_until IS NULL OR valid_until>NOW()) LIMIT 1");
        $q->execute(['slug'=>$slug]); $p=$q->fetch(PDO::FETCH_ASSOC); if(!$p)throw new CmsPageNotFound(); return $this->normalize($p);
    }

    /** Protected, bounded page read model for the CMS-005 workspace. */
    public function listForAdmin(int $actorId,array $filters=[]):array
    {
        $requestedType=$filters['page_type']??'';
        if(!is_string($requestedType)||($requestedType!==''&&!in_array($requestedType,self::PAGE_TYPES,true)))throw new CmsPageValidation('Invalid page type filter.');
        $this->authorization->require($actorId,$requestedType===''?'CMS_PAGE_READ':$this->permissionCode($requestedType,'READ'),self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $search=$filters['search']??'';
        $status=$filters['status']??'';
        $category=$filters['category']??'';
        $page=$filters['page']??1;
        $pageSize=$filters['page_size']??20;
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new CmsPageValidation('Invalid search.');
        $search=trim($search);
        if(!is_string($status)||!in_array($status,['','DRAFT','PUBLISHED'],true))throw new CmsPageValidation('Invalid status filter.');
        if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80)throw new CmsPageValidation('Invalid category filter.');
        if(is_string($page)&&preg_match('/^[1-9][0-9]{0,4}$/D',$page))$page=(int)$page;
        if(is_string($pageSize)&&preg_match('/^[1-9][0-9]{0,2}$/D',$pageSize))$pageSize=(int)$pageSize;
        if(!is_int($page)||$page<1||$page>10000||!is_int($pageSize)||$pageSize<1||$pageSize>50)throw new CmsPageValidation('Invalid pagination.');
        $where="status IN ('DRAFT','PUBLISHED')";
        $params=[];
        if($requestedType==='')$where.=" AND page_type IN ('GENERAL','SERVICE','PROFILE','FAQ')";
        else{$where.=' AND page_type=:page_type';$params['page_type']=$requestedType;}
        if($status!==''){$where.=' AND status=:status';$params['status']=$status;}
        if(trim($category)!==''){$where.=' AND category=:category';$params['category']=trim($category);}
        if($search!==''){
            $escaped=str_replace(['!','%','_'],['!!','!%','!_'],$search);
            $where.=" AND (title LIKE :search_title ESCAPE '!' OR slug LIKE :search_slug ESCAPE '!')";
            $params['search_title']='%'.$escaped.'%';
            $params['search_slug']='%'.$escaped.'%';
        }
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM cms_page WHERE {$where}");
        foreach($params as $key=>$value)$count->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $count->execute();
        $total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;
        $query=$this->pdo->prepare(
            "SELECT id,slug,title,summary,page_type,category,status,published_at,valid_until,updated_at
             FROM cms_page WHERE {$where}
             ORDER BY updated_at DESC,id DESC LIMIT :limit OFFSET :offset"
        );
        foreach($params as $key=>$value)$query->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $query->bindValue(':limit',$pageSize,PDO::PARAM_INT);
        $query->bindValue(':offset',$offset,PDO::PARAM_INT);
        $query->execute();
        $items=[];
        foreach($query->fetchAll(PDO::FETCH_ASSOC) as $row){
            $items[]=[
                'id'=>(int)$row['id'],'slug'=>(string)$row['slug'],'title'=>(string)$row['title'],
                'summary'=>$row['summary']===null?null:(string)$row['summary'],
                'page_type'=>(string)$row['page_type'],'category'=>$row['category']===null?null:(string)$row['category'],'status'=>(string)$row['status'],
                'published_at'=>$row['published_at']===null?null:(string)$row['published_at'],
                'valid_until'=>$row['valid_until']===null?null:(string)$row['valid_until'],
                'updated_at'=>(string)$row['updated_at']
            ];
        }
        return ['items'=>$items,'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    /** Protected page detail; actor IDs and internal authorization rows are never returned. */
    public function detailForAdmin(int $actorId,int $pageId):array
    {
        if($pageId<1)throw new CmsPageValidation('Invalid page identifier.');
        $q=$this->pdo->prepare(
            'SELECT id,slug,title,summary,body,page_type,category,status,published_at,valid_until,created_at,updated_at
             FROM cms_page WHERE id=:id LIMIT 1'
        );
        $q->execute(['id'=>$pageId]);
        $p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound();
        $this->authorization->require($actorId,$this->permissionCode((string)$p['page_type'],'READ'),self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $seo = [
            'seo_title'=>null,'seo_description'=>null,'canonical_path'=>null,
            'robots_index'=>1,'robots_follow'=>1
        ];
        $seoTable = $this->pdo->prepare(
            "SELECT 1 FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='cms_page_seo'"
        );
        $seoTable->execute();
        if ($seoTable->fetchColumn()) {
            $seoQuery = $this->pdo->prepare(
                'SELECT seo_title,seo_description,canonical_path,robots_index,robots_follow
                 FROM cms_page_seo WHERE page_id=:id LIMIT 1'
            );
            $seoQuery->execute(['id'=>$pageId]);
            $seo = $seoQuery->fetch(PDO::FETCH_ASSOC) ?: $seo;
        }
        return [
            'id'=>(int)$p['id'],'slug'=>(string)$p['slug'],'title'=>(string)$p['title'],
            'summary'=>$p['summary']===null?null:(string)$p['summary'],'body'=>(string)$p['body'],
            'page_type'=>(string)$p['page_type'],'category'=>$p['category']===null?null:(string)$p['category'],'status'=>(string)$p['status'],
            'published_at'=>$p['published_at']===null?null:(string)$p['published_at'],
            'valid_until'=>$p['valid_until']===null?null:(string)$p['valid_until'],
            'created_at'=>(string)$p['created_at'],'updated_at'=>(string)$p['updated_at'],
            'seo'=>[
                'seo_title'=>$seo['seo_title']===null?null:(string)$seo['seo_title'],
                'seo_description'=>$seo['seo_description']===null?null:(string)$seo['seo_description'],
                'canonical_path'=>$seo['canonical_path']===null?null:(string)$seo['canonical_path'],
                'robots_index'=>(int)$seo['robots_index'],
                'robots_follow'=>(int)$seo['robots_follow']
            ]
        ];
    }

    /** Counts are calculated from persisted DRAFT/PUBLISHED rows only. */
    public function dashboardSummary(int $actorId):array
    {
        $this->authorization->require($actorId,'CMS_DASHBOARD_VIEW',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $q=$this->pdo->query(
            "SELECT
               SUM(CASE WHEN status='DRAFT' THEN 1 ELSE 0 END) AS draft_count,
               SUM(CASE WHEN status='PUBLISHED' AND (valid_until IS NULL OR valid_until>NOW()) THEN 1 ELSE 0 END) AS published_count,
               SUM(CASE WHEN status='PUBLISHED' AND valid_until IS NOT NULL
                         AND valid_until>NOW() AND valid_until<=DATE_ADD(NOW(),INTERVAL 7 DAY)
                        THEN 1 ELSE 0 END) AS expiring_soon_count
             FROM cms_page WHERE status IN ('DRAFT','PUBLISHED') AND page_type IN ('GENERAL','SERVICE','PROFILE','FAQ')"
        );
        $row=$q->fetch(PDO::FETCH_ASSOC)?:[];
        return [
            'draft_count'=>(int)($row['draft_count']??0),
            'published_count'=>(int)($row['published_count']??0),
            'expiring_soon_count'=>(int)($row['expiring_soon_count']??0)
        ];
    }


    /** Public published-only FAQ directory using the existing CMS page records. */
    /** Public published-only directory for PROFILE or SERVICE pages; reuses the shared CMS page lifecycle. */
    public function publicDirectoryList(string $type,array $filters=[]):array
    {
        if(!in_array($type,['PROFILE','SERVICE'],true))throw new CmsPageNotFound();
        $search=$filters['search']??'';
        $page=$filters['page']??1;
        $pageSize=$filters['page_size']??10;
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new CmsPageValidation('Invalid search.');
        if(is_string($page)&&preg_match('/^[1-9][0-9]{0,4}$/D',$page))$page=(int)$page;
        if(is_string($pageSize)&&preg_match('/^[1-9][0-9]{0,2}$/D',$pageSize))$pageSize=(int)$pageSize;
        if(!is_int($page)||$page<1||$page>10000||!is_int($pageSize)||$pageSize<1||$pageSize>50)throw new CmsPageValidation('Invalid pagination.');
        $where="page_type=:type AND status='PUBLISHED' AND published_at<=NOW() AND (valid_until IS NULL OR valid_until>NOW())";
        $params=['type'=>$type];
        if(trim($search)!==''){
            $escaped=str_replace(['!','%','_'],['!!','!%','!_'],trim($search));
            $where.=" AND (title LIKE :search_title ESCAPE '!' OR summary LIKE :search_summary ESCAPE '!')";
            $params['search_title']='%'.$escaped.'%';
            $params['search_summary']='%'.$escaped.'%';
        }
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM cms_page WHERE {$where}");
        foreach($params as $key=>$value)$count->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $count->execute();
        $total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;
        $query=$this->pdo->prepare("SELECT slug,title,summary,category,published_at FROM cms_page WHERE {$where} ORDER BY published_at DESC,id DESC LIMIT :limit OFFSET :offset");
        foreach($params as $key=>$value)$query->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $query->bindValue(':limit',$pageSize,PDO::PARAM_INT);
        $query->bindValue(':offset',$offset,PDO::PARAM_INT);
        $query->execute();
        $items=[];
        foreach($query->fetchAll(PDO::FETCH_ASSOC) as $row)$items[]=[
            'slug'=>(string)$row['slug'],'title'=>(string)$row['title'],
            'summary'=>$row['summary']===null?null:(string)$row['summary'],
            'category'=>$row['category']===null?null:(string)$row['category'],
            'published_at'=>(string)$row['published_at']
        ];
        return ['items'=>$items,'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    public function publicFaqList(array $filters=[]):array
    {
        $search=$filters['search']??'';
        $category=$filters['category']??'';
        $page=$filters['page']??1;
        $pageSize=$filters['page_size']??10;
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new CmsPageValidation('Invalid search.');
        if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80)throw new CmsPageValidation('Invalid category filter.');
        if(is_string($page)&&preg_match('/^[1-9][0-9]{0,4}$/D',$page))$page=(int)$page;
        if(is_string($pageSize)&&preg_match('/^[1-9][0-9]{0,2}$/D',$pageSize))$pageSize=(int)$pageSize;
        if(!is_int($page)||$page<1||$page>10000||!is_int($pageSize)||$pageSize<1||$pageSize>50)throw new CmsPageValidation('Invalid pagination.');
        $where="page_type='FAQ' AND status='PUBLISHED' AND published_at<=NOW() AND (valid_until IS NULL OR valid_until>NOW())";
        $params=[];
        if(trim($category)!==''){$where.=' AND category=:category';$params['category']=trim($category);}
        if(trim($search)!==''){
            $escaped=str_replace(['!','%','_'],['!!','!%','!_'],trim($search));
            $where.=" AND (title LIKE :search_title ESCAPE '!' OR summary LIKE :search_summary ESCAPE '!')";
            $params['search_title']='%'.$escaped.'%';
            $params['search_summary']='%'.$escaped.'%';
        }
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM cms_page WHERE {$where}");
        foreach($params as $key=>$value)$count->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $count->execute();
        $total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;
        $query=$this->pdo->prepare(
            "SELECT slug,title,summary,category,published_at
             FROM cms_page WHERE {$where}
             ORDER BY published_at DESC,id DESC LIMIT :limit OFFSET :offset"
        );
        foreach($params as $key=>$value)$query->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $query->bindValue(':limit',$pageSize,PDO::PARAM_INT);
        $query->bindValue(':offset',$offset,PDO::PARAM_INT);
        $query->execute();
        $items=[];
        foreach($query->fetchAll(PDO::FETCH_ASSOC) as $row){
            $items[]=[
                'slug'=>(string)$row['slug'],
                'title'=>(string)$row['title'],
                'summary'=>$row['summary']===null?null:(string)$row['summary'],
                'category'=>$row['category']===null?null:(string)$row['category'],
                'published_at'=>(string)$row['published_at']
            ];
        }
        return ['items'=>$items,'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    /** Public published-only list for NEWS or ANNOUNCEMENT. */
    public function publicListByType(string $type,array $filters=[]):array
    {
        if(!in_array($type,self::EDITORIAL_TYPES,true))throw new CmsPageNotFound();
        $search=$filters['search']??'';$category=$filters['category']??'';
        $page=$filters['page']??1;$pageSize=$filters['page_size']??10;
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new CmsPageValidation('Invalid search.');
        if(!is_string($category)||$this->charLength($category)>80||preg_match('//u',$category)!==1)throw new CmsPageValidation('Invalid category filter.');
        if(is_string($page)&&preg_match('/^[1-9][0-9]{0,4}$/D',$page))$page=(int)$page;
        if(is_string($pageSize)&&preg_match('/^[1-9][0-9]{0,2}$/D',$pageSize))$pageSize=(int)$pageSize;
        if(!is_int($page)||$page<1||$page>10000||!is_int($pageSize)||$pageSize<1||$pageSize>50)throw new CmsPageValidation('Invalid pagination.');
        $where="page_type=:type AND status='PUBLISHED' AND published_at<=NOW() AND (valid_until IS NULL OR valid_until>NOW())";
        $params=['type'=>$type];
        if(trim($category)!==''){$where.=' AND category=:category';$params['category']=trim($category);}
        if(trim($search)!==''){
            $escaped=str_replace(['!','%','_'],['!!','!%','!_'],trim($search));
            $where.=" AND (title LIKE :search_title ESCAPE '!' OR summary LIKE :search_summary ESCAPE '!')";
            $params['search_title']='%'.$escaped.'%';$params['search_summary']='%'.$escaped.'%';
        }
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM cms_page WHERE {$where}");
        foreach($params as $key=>$value)$count->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $count->execute();$total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;
        $q=$this->pdo->prepare("SELECT id,slug,title,summary,category,page_type,published_at,valid_until FROM cms_page WHERE {$where} ORDER BY published_at DESC,id DESC LIMIT :limit OFFSET :offset");
        foreach($params as $key=>$value)$q->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $q->bindValue(':limit',$pageSize,PDO::PARAM_INT);$q->bindValue(':offset',$offset,PDO::PARAM_INT);$q->execute();
        $items=[];
        foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row)$items[]=[
            'slug'=>(string)$row['slug'],'title'=>(string)$row['title'],
            'summary'=>$row['summary']===null?null:(string)$row['summary'],
            'category'=>$row['category']===null?null:(string)$row['category'],
            'page_type'=>(string)$row['page_type'],'published_at'=>(string)$row['published_at'],
            'valid_until'=>$row['valid_until']===null?null:(string)$row['valid_until']
        ];
        return ['items'=>$items,'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    /** Public published-only detail with an exact content-type match. */
    public function publicByTypeAndSlug(string $type,string $slug):array
    {
        if(!in_array($type,self::EDITORIAL_TYPES,true)||!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug))throw new CmsPageNotFound();
        $q=$this->pdo->prepare("SELECT id,slug,title,summary,body,page_type,category,status,author_user_id,published_at,valid_until,created_at,updated_at FROM cms_page WHERE page_type=:type AND slug=:slug AND status='PUBLISHED' AND published_at<=NOW() AND (valid_until IS NULL OR valid_until>NOW()) LIMIT 1");
        $q->execute(['type'=>$type,'slug'=>$slug]);$p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound();
        return $this->normalize($p);
    }

    private function permissionCode(string $type,string $action):string
    {
        $prefix=match($type){
            'NEWS'=>'CMS_NEWS',
            'ANNOUNCEMENT'=>'CMS_ANNOUNCEMENT',
            'GENERAL','SERVICE','PROFILE','FAQ'=>'CMS_PAGE',
            default=>throw new CmsPageValidation('Invalid page type.')
        };
        if(!in_array($action,['READ','CREATE','EDIT','PREVIEW','PUBLISH'],true))throw new CmsPageValidation('Invalid permission action.');
        return $prefix.'_'.$action;
    }

    private function eventCode(string $type,string $suffix):string
    {
        $prefix=match($type){'NEWS'=>'CMS_NEWS','ANNOUNCEMENT'=>'CMS_ANNOUNCEMENT',default=>'CMS_PAGE'};
        return $prefix.'_'.$suffix;
    }

    private function snapshot(int $id,array $d,string $status,int $actor,string $note):void
    {
        $q=$this->pdo->prepare('SELECT COALESCE(MAX(version_no),0)+1 FROM cms_content_revision WHERE page_id=:id'); $q->execute(['id'=>$id]); $v=(int)$q->fetchColumn();
        $q=$this->pdo->prepare('INSERT INTO cms_content_revision(page_id,version_no,slug_snapshot,title_snapshot,category_snapshot,body_snapshot,status_snapshot,changed_by_user_id,change_note,created_at) VALUES(:id,:v,:slug,:title,:category,:body,:status,:actor,:note,NOW())');
        $q->execute(['id'=>$id,'v'=>$v,'slug'=>$d['slug'],'title'=>$d['title'],'category'=>$d['category']??null,'body'=>$d['body'],'status'=>$status,'actor'=>$actor,'note'=>$note]);
    }
    private function validate(array $i):array
    {
        $slug=$i['slug']??null;$title=$i['title']??null;$body=$i['body']??null;$summary=$i['summary']??null;$type=$i['page_type']??'GENERAL';$category=$i['category']??null;$until=$i['valid_until']??null;
        if(!is_string($slug)||!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||strlen($slug)>220)throw new CmsPageValidation('Invalid slug.');
        if(!is_string($title)||trim($title)===''||$this->charLength($title)>200)throw new CmsPageValidation('Invalid title.');
        if(!is_string($body)||trim($body)===''||strlen($body)>100000||preg_match('//u',$body)!==1)throw new CmsPageValidation('Invalid body.');
        if($summary!==null&&(!is_string($summary)||$this->charLength($summary)>500))throw new CmsPageValidation('Invalid summary.');
        if(!is_string($type)||!in_array($type,self::PAGE_TYPES,true))throw new CmsPageValidation('Invalid page type.');
        if($category!==null){if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80||preg_match('/[\\x00-\\x1F\\x7F]/u',$category))throw new CmsPageValidation('Invalid category.');$category=trim($category);if($category==='')$category=null;}
        if($until!==null){
            if(!is_string($until)||!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D',$until))throw new CmsPageValidation('Invalid expiry.');
            $date=\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$until);$errors=\DateTimeImmutable::getLastErrors();
            if(!$date||($errors!==false&&($errors['warning_count']>0||$errors['error_count']>0))||$date->format('Y-m-d H:i:s')!==$until)throw new CmsPageValidation('Invalid expiry.');
        }
        return ['slug'=>$slug,'title'=>trim($title),'summary'=>$summary,'body'=>$body,'page_type'=>$type,'category'=>$category,'valid_until'=>$until];
    }
    private function charLength(string $value):int
    {
        if(preg_match('//u',$value)!==1)throw new CmsPageValidation('Invalid UTF-8 text.');
        preg_match_all('/./us',$value,$matches);
        return count($matches[0]);
    }
    private function normalize(array $p):array
    {
        return ['id'=>(int)$p['id'],'slug'=>(string)$p['slug'],'title'=>(string)$p['title'],'summary'=>$p['summary']===null?null:(string)$p['summary'],'body'=>(string)$p['body'],'page_type'=>(string)$p['page_type'],'category'=>isset($p['category'])&&$p['category']!==null?(string)$p['category']:null,'status'=>(string)$p['status'],'published_at'=>isset($p['published_at'])&&$p['published_at']!==null?(string)$p['published_at']:null,'valid_until'=>isset($p['valid_until'])&&$p['valid_until']!==null?(string)$p['valid_until']:null];
    }
}
class CmsPageValidation extends RuntimeException {}
class CmsPageNotFound extends RuntimeException {}
class CmsPageConflict extends RuntimeException {}
