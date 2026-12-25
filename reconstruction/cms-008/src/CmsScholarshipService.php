<?php
declare(strict_types=1);

namespace Simkama\Cms008;

use DateTimeImmutable;
use DateTimeZone;
use PDO;
use Simkama\Cms\CmsPageConflict;
use Simkama\Cms\CmsPageNotFound;
use Simkama\Cms\CmsPageValidation;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationDenied;
use Simkama\Security\AuthorizationService;
use Throwable;

final class CmsScholarshipService
{
    private const SCOPE_TYPE='SYSTEM';
    private const SCOPE_REF_TYPE='SYSTEM';
    private const SCOPE_REF_ID=1;
    private const TZ='Asia/Jakarta';

    public function __construct(private readonly PDO $pdo,private readonly AuthorizationService $authorization,private readonly AuditLogger $audit) {}
    public static function fromPdo(PDO $pdo):self { return new self($pdo,new AuthorizationService($pdo),new AuditLogger($pdo)); }

    public function createDraft(int $actorId,array $input,?string $ip=null):int
    {
        $d=$this->validate($input);
        $this->authorization->require($actorId,'CMS_SCHOLARSHIP_CREATE',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $this->pdo->beginTransaction();
        try{
            $q=$this->pdo->prepare("INSERT INTO cms_page(slug,title,seo_title,seo_description,summary,body,page_type,category,status,author_user_id,reviewer_user_id,published_at,valid_until,created_at,updated_at) VALUES(:slug,:title,:seo_title,:seo_description,:summary,:body,'SCHOLARSHIP',:category,'DRAFT',:actor,NULL,NULL,:until,NOW(),NOW())");
            $q->execute(['slug'=>$d['slug'],'title'=>$d['title'],'seo_title'=>$d['seo_title'],'seo_description'=>$d['seo_description'],'summary'=>$d['summary'],'body'=>$d['body'],'category'=>$d['category'],'actor'=>$actorId,'until'=>$d['valid_until']]);
            $id=(int)$this->pdo->lastInsertId();
            $this->writeDetail($id,$d);
            $this->snapshot($id,$d,'DRAFT',$actorId,'Initial scholarship information draft');
            $this->audit->record($actorId,'CMS_SCHOLARSHIP_DRAFT_CREATED','cms_page',$id,[],$ip);
            $this->pdo->commit();
            return $id;
        }catch(Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }

    public function updateDraft(int $actorId,int $pageId,array $input,?string $ip=null):void
    {
        if($pageId<1)throw new CmsPageValidation('Invalid scholarship identifier.');
        $d=$this->validate($input);
        $this->pdo->beginTransaction();
        try{
            $q=$this->pdo->prepare('SELECT status,page_type FROM cms_page WHERE id=:id FOR UPDATE');
            $q->execute(['id'=>$pageId]);$p=$q->fetch(PDO::FETCH_ASSOC);
            if(!$p||(string)$p['page_type']!=='SCHOLARSHIP')throw new CmsPageNotFound();
            $this->authorization->require($actorId,'CMS_SCHOLARSHIP_EDIT',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
            if($p['status']!=='DRAFT')throw new CmsPageConflict();
            $u=$this->pdo->prepare("UPDATE cms_page SET slug=:slug,title=:title,seo_title=:seo_title,seo_description=:seo_description,summary=:summary,body=:body,category=:category,valid_until=:until,updated_at=NOW() WHERE id=:id AND page_type='SCHOLARSHIP' AND status='DRAFT'");
            $u->execute(['slug'=>$d['slug'],'title'=>$d['title'],'seo_title'=>$d['seo_title'],'seo_description'=>$d['seo_description'],'summary'=>$d['summary'],'body'=>$d['body'],'category'=>$d['category'],'until'=>$d['valid_until'],'id'=>$pageId]);
            $this->writeDetail($pageId,$d);
            $this->snapshot($pageId,$d,'DRAFT',$actorId,'Scholarship information draft updated');
            $this->audit->record($actorId,'CMS_SCHOLARSHIP_DRAFT_UPDATED','cms_page',$pageId,[],$ip);
            $this->pdo->commit();
        }catch(Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }

    public function publish(int $actorId,int $pageId,?string $ip=null):void
    {
        if($pageId<1)throw new CmsPageValidation('Invalid scholarship identifier.');
        $this->pdo->beginTransaction();
        try{
            $q=$this->pdo->prepare("SELECT p.*,CASE WHEN p.valid_until IS NOT NULL AND p.valid_until<=NOW() THEN 1 ELSE 0 END AS is_expired,d.provider_name,d.eligibility_summary,d.required_documents_summary,d.opening_date,d.closing_date,d.official_source_url,d.public_contact,d.source_verified_at FROM cms_page p JOIN cms_scholarship_detail d ON d.page_id=p.id WHERE p.id=:id FOR UPDATE");
            $q->execute(['id'=>$pageId]);$p=$q->fetch(PDO::FETCH_ASSOC);
            if(!$p||(string)$p['page_type']!=='SCHOLARSHIP')throw new CmsPageNotFound();
            $this->authorization->require($actorId,'CMS_SCHOLARSHIP_PUBLISH',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
            if($p['status']!=='DRAFT')throw new CmsPageConflict();
            if((int)$p['author_user_id']===$actorId)throw new AuthorizationDenied('Distinct-actor publication required.');
            if((int)$p['is_expired']===1)throw new CmsPageValidation('Publication expiry must be in the future.');
            $u=$this->pdo->prepare("UPDATE cms_page SET status='PUBLISHED',published_at=NOW(),reviewer_user_id=:actor,updated_at=NOW() WHERE id=:id AND page_type='SCHOLARSHIP' AND status='DRAFT'");
            $u->execute(['actor'=>$actorId,'id'=>$pageId]);
            if($u->rowCount()!==1)throw new CmsPageConflict();
            $this->snapshot($pageId,$this->rowToInput($p),'PUBLISHED',$actorId,'Scholarship information published');
            $this->audit->record($actorId,'CMS_SCHOLARSHIP_PUBLISHED','cms_page',$pageId,[],$ip);
            $this->pdo->commit();
        }catch(Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }

    public function detailForAdmin(int $actorId,int $pageId):array
    {
        if($pageId<1)throw new CmsPageValidation('Invalid scholarship identifier.');
        $this->authorization->require($actorId,'CMS_SCHOLARSHIP_READ',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $q=$this->pdo->prepare("SELECT p.*,d.provider_name,d.eligibility_summary,d.required_documents_summary,d.opening_date,d.closing_date,d.official_source_url,d.public_contact,d.source_verified_at FROM cms_page p JOIN cms_scholarship_detail d ON d.page_id=p.id WHERE p.id=:id AND p.page_type='SCHOLARSHIP'");
        $q->execute(['id'=>$pageId]);$p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound();
        return $this->normalize($p);
    }

    public function preview(int $actorId,int $pageId):array
    {
        if($pageId<1)throw new CmsPageValidation('Invalid scholarship identifier.');
        $this->authorization->require($actorId,'CMS_SCHOLARSHIP_PREVIEW',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $q=$this->pdo->prepare("SELECT p.*,d.provider_name,d.eligibility_summary,d.required_documents_summary,d.opening_date,d.closing_date,d.official_source_url,d.public_contact,d.source_verified_at FROM cms_page p JOIN cms_scholarship_detail d ON d.page_id=p.id WHERE p.id=:id AND p.page_type='SCHOLARSHIP'");
        $q->execute(['id'=>$pageId]);$p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound();
        return $this->normalize($p);
    }

    public function listForAdmin(int $actorId,array $filters=[]):array
    {
        $this->authorization->require($actorId,'CMS_SCHOLARSHIP_READ',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $search=$filters['search']??'';$category=$filters['category']??'';$status=$filters['status']??'';
        $page=$filters['page']??1;$pageSize=$filters['page_size']??20;
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new CmsPageValidation('Invalid scholarship search.');
        if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80)throw new CmsPageValidation('Invalid scholarship category.');
        if(!is_string($status)||!in_array($status,['','DRAFT','PUBLISHED'],true))throw new CmsPageValidation('Invalid scholarship status.');
        $page=$this->positiveInt($page,10000,'page');$pageSize=$this->positiveInt($pageSize,50,'page_size');
        $where="p.page_type='SCHOLARSHIP' AND p.status IN ('DRAFT','PUBLISHED')";$params=[];
        if($status!==''){$where.=' AND p.status=:status';$params['status']=$status;}
        if(trim($category)!==''){$where.=' AND p.category=:category';$params['category']=trim($category);}
        if(trim($search)!==''){
            $escaped=str_replace(['!','%','_'],['!!','!%','!_'],trim($search));
            $where.=" AND (p.title LIKE :title ESCAPE '!' OR p.slug LIKE :slug ESCAPE '!' OR d.provider_name LIKE :provider ESCAPE '!')";
            $params['title']='%'.$escaped.'%';$params['slug']='%'.$escaped.'%';$params['provider']='%'.$escaped.'%';
        }
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM cms_page p JOIN cms_scholarship_detail d ON d.page_id=p.id WHERE {$where}");
        foreach($params as $k=>$v)$count->bindValue(':'.$k,$v,PDO::PARAM_STR);$count->execute();$total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;
        $q=$this->pdo->prepare("SELECT p.id,p.slug,p.title,p.seo_title,p.seo_description,p.summary,p.category,p.status,p.published_at,p.valid_until,p.updated_at,d.provider_name,d.eligibility_summary,d.required_documents_summary,d.opening_date,d.closing_date,d.official_source_url,d.public_contact,d.source_verified_at FROM cms_page p JOIN cms_scholarship_detail d ON d.page_id=p.id WHERE {$where} ORDER BY COALESCE(d.opening_date,d.closing_date,'9999-12-31') ASC,p.id ASC LIMIT :limit OFFSET :offset");
        foreach($params as $k=>$v)$q->bindValue(':'.$k,$v,PDO::PARAM_STR);$q->bindValue(':limit',$pageSize,PDO::PARAM_INT);$q->bindValue(':offset',$offset,PDO::PARAM_INT);$q->execute();
        $items=[];foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row)$items[]=$this->normalize($row);
        return ['items'=>$items,'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    public function publicList(array $filters=[]):array
    {
        $period=$filters['period']??'active';$search=$filters['search']??'';$category=$filters['category']??'';
        $page=$filters['page']??1;$pageSize=$filters['page_size']??10;
        if(!is_string($period)||!in_array($period,['active','closed','all'],true))throw new CmsPageValidation('Invalid scholarship period.');
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new CmsPageValidation('Invalid scholarship search.');
        if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80)throw new CmsPageValidation('Invalid scholarship category.');
        $page=$this->positiveInt($page,10000,'page');$pageSize=$this->positiveInt($pageSize,50,'page_size');
        $where="p.page_type='SCHOLARSHIP' AND p.status='PUBLISHED' AND p.published_at<=NOW() AND (p.valid_until IS NULL OR p.valid_until>NOW())";
        $today=(new DateTimeImmutable('today',new DateTimeZone(self::TZ)))->format('Y-m-d');
        $params=[];
        if($period==='closed'){$where.=" AND d.closing_date IS NOT NULL AND d.closing_date<:today";$params['today']=$today;}
        if($period==='active'){$where.=" AND (d.closing_date IS NULL OR d.closing_date>=:today)";$params['today']=$today;}
        if(trim($category)!==''){$where.=' AND p.category=:category';$params['category']=trim($category);}
        if(trim($search)!==''){
            $escaped=str_replace(['!','%','_'],['!!','!%','!_'],trim($search));
            $where.=" AND (p.title LIKE :title ESCAPE '!' OR p.summary LIKE :summary ESCAPE '!' OR d.provider_name LIKE :provider ESCAPE '!')";
            $params['title']='%'.$escaped.'%';$params['summary']='%'.$escaped.'%';$params['provider']='%'.$escaped.'%';
        }
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM cms_page p JOIN cms_scholarship_detail d ON d.page_id=p.id WHERE {$where}");
        foreach($params as $k=>$v)$count->bindValue(':'.$k,$v,PDO::PARAM_STR);$count->execute();$total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;
        $order=$period==='closed'?'d.closing_date DESC,p.id DESC':"COALESCE(d.opening_date,d.closing_date,'9999-12-31') ASC,p.id ASC";
        $q=$this->pdo->prepare("SELECT p.id,p.slug,p.title,p.seo_title,p.seo_description,p.summary,p.category,p.status,p.published_at,p.valid_until,p.updated_at,d.provider_name,d.eligibility_summary,d.required_documents_summary,d.opening_date,d.closing_date,d.official_source_url,d.public_contact,d.source_verified_at FROM cms_page p JOIN cms_scholarship_detail d ON d.page_id=p.id WHERE {$where} ORDER BY {$order} LIMIT :limit OFFSET :offset");
        foreach($params as $k=>$v)$q->bindValue(':'.$k,$v,PDO::PARAM_STR);$q->bindValue(':limit',$pageSize,PDO::PARAM_INT);$q->bindValue(':offset',$offset,PDO::PARAM_INT);$q->execute();
        $items=[];foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row)$items[]=$this->normalize($row);
        return ['items'=>$items,'period'=>$period,'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    public function publicBySlug(string $slug):array
    {
        if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||strlen($slug)>220)throw new CmsPageNotFound();
        $q=$this->pdo->prepare("SELECT p.id,p.slug,p.title,p.seo_title,p.seo_description,p.summary,p.body,p.category,p.status,p.published_at,p.valid_until,p.updated_at,d.provider_name,d.eligibility_summary,d.required_documents_summary,d.opening_date,d.closing_date,d.official_source_url,d.public_contact,d.source_verified_at FROM cms_page p JOIN cms_scholarship_detail d ON d.page_id=p.id WHERE p.slug=:slug AND p.page_type='SCHOLARSHIP' AND p.status='PUBLISHED' AND p.published_at<=NOW() AND (p.valid_until IS NULL OR p.valid_until>NOW()) LIMIT 1");
        $q->execute(['slug'=>$slug]);$p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound();
        return $this->normalize($p);
    }

    private function rowToInput(array $p):array
    {
        return ['slug'=>(string)$p['slug'],'title'=>(string)$p['title'],'seo_title'=>$p['seo_title']??null,'seo_description'=>$p['seo_description']??null,'summary'=>$p['summary'],'body'=>(string)$p['body'],'category'=>$p['category'],'valid_until'=>$p['valid_until'],'provider_name'=>$p['provider_name'],'eligibility_summary'=>$p['eligibility_summary'],'required_documents_summary'=>$p['required_documents_summary'],'opening_date'=>$p['opening_date'],'closing_date'=>$p['closing_date'],'official_source_url'=>$p['official_source_url'],'public_contact'=>$p['public_contact'],'source_verified_at'=>$p['source_verified_at']];
    }

    private function writeDetail(int $id,array $d):void
    {
        $q=$this->pdo->prepare("INSERT INTO cms_scholarship_detail(page_id,provider_name,eligibility_summary,required_documents_summary,opening_date,closing_date,official_source_url,public_contact,source_verified_at,created_at,updated_at) VALUES(:id,:provider,:eligibility,:documents,:opening,:closing,:url,:contact,:verified,NOW(),NOW()) ON DUPLICATE KEY UPDATE provider_name=VALUES(provider_name),eligibility_summary=VALUES(eligibility_summary),required_documents_summary=VALUES(required_documents_summary),opening_date=VALUES(opening_date),closing_date=VALUES(closing_date),official_source_url=VALUES(official_source_url),public_contact=VALUES(public_contact),source_verified_at=VALUES(source_verified_at),updated_at=NOW()");
        $q->execute(['id'=>$id,'provider'=>$d['provider_name'],'eligibility'=>$d['eligibility_summary'],'documents'=>$d['required_documents_summary'],'opening'=>$d['opening_date'],'closing'=>$d['closing_date'],'url'=>$d['official_source_url'],'contact'=>$d['public_contact'],'verified'=>$d['source_verified_at']]);
    }

    private function snapshot(int $pageId,array $d,string $status,int $actor,string $note):void
    {
        $q=$this->pdo->prepare('SELECT COALESCE(MAX(version_no),0)+1 FROM cms_content_revision WHERE page_id=:id');$q->execute(['id'=>$pageId]);$version=(int)$q->fetchColumn();
        $q=$this->pdo->prepare('INSERT INTO cms_content_revision(page_id,version_no,slug_snapshot,title_snapshot,seo_title_snapshot,seo_description_snapshot,category_snapshot,body_snapshot,status_snapshot,changed_by_user_id,change_note,created_at) VALUES(:id,:version,:slug,:title,:seo_title,:seo_description,:category,:body,:status,:actor,:note,NOW())');
        $q->execute(['id'=>$pageId,'version'=>$version,'slug'=>$d['slug'],'title'=>$d['title'],'seo_title'=>$d['seo_title']??null,'seo_description'=>$d['seo_description']??null,'category'=>$d['category'],'body'=>$d['body'],'status'=>$status,'actor'=>$actor,'note'=>$note]);
        $revisionId=(int)$this->pdo->lastInsertId();
        $r=$this->pdo->prepare('INSERT INTO cms_scholarship_revision(content_revision_id,provider_name,eligibility_summary,required_documents_summary,opening_date,closing_date,official_source_url,public_contact,source_verified_at,created_at) VALUES(:revision,:provider,:eligibility,:documents,:opening,:closing,:url,:contact,:verified,NOW())');
        $r->execute(['revision'=>$revisionId,'provider'=>$d['provider_name'],'eligibility'=>$d['eligibility_summary'],'documents'=>$d['required_documents_summary'],'opening'=>$d['opening_date'],'closing'=>$d['closing_date'],'url'=>$d['official_source_url'],'contact'=>$d['public_contact'],'verified'=>$d['source_verified_at']]);
    }

    private function validate(array $i):array
    {
        $slug=$i['slug']??null;$title=$i['title']??null;$body=$i['body']??null;$summary=$i['summary']??null;$category=$i['category']??null;$until=$i['valid_until']??null;$seoTitle=$i['seo_title']??null;$seoDescription=$i['seo_description']??null;
        if(!is_string($slug)||!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||strlen($slug)>220)throw new CmsPageValidation('Invalid scholarship slug.');
        if(!is_string($title)||trim($title)===''||$this->charLength($title)>200)throw new CmsPageValidation('Invalid scholarship title.');
        if($seoTitle!==null&&(!is_string($seoTitle)||$this->charLength($seoTitle)>200||preg_match('//u',$seoTitle)!==1||preg_match('/[\\x00-\\x1F\\x7F]/u',$seoTitle)))throw new CmsPageValidation('Invalid SEO title.');
        if($seoDescription!==null&&(!is_string($seoDescription)||$this->charLength($seoDescription)>320||preg_match('//u',$seoDescription)!==1||preg_match('/[\\x00-\\x1F\\x7F]/u',$seoDescription)))throw new CmsPageValidation('Invalid SEO description.');
        $seoTitle=$seoTitle===null||trim($seoTitle)===''?null:trim($seoTitle);$seoDescription=$seoDescription===null||trim($seoDescription)===''?null:trim($seoDescription);
        if(!is_string($body)||trim($body)===''||strlen($body)>100000||preg_match('//u',$body)!==1)throw new CmsPageValidation('Invalid scholarship body.');
        if($summary!==null&&(!is_string($summary)||$this->charLength($summary)>500))throw new CmsPageValidation('Invalid scholarship summary.');
        if($category!==null){if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80||preg_match('/[\x00-\x1F\x7F]/u',$category))throw new CmsPageValidation('Invalid scholarship category.');$category=trim($category);if($category==='')$category=null;}
        $provider=$this->text($i['provider_name']??null,200,false,'provider',false);
        if($provider===null)throw new CmsPageValidation('Provider name is required.');
        $eligibility=$this->text($i['eligibility_summary']??null,3000,true,'eligibility',true);
        $documents=$this->text($i['required_documents_summary']??null,3000,true,'required documents',true);
        $opening=$this->dateValue($i['opening_date']??null,true,'opening date');
        $closing=$this->dateValue($i['closing_date']??null,true,'closing date');
        if($opening!==null&&$closing!==null&&$closing<$opening)throw new CmsPageValidation('Closing date must not precede opening date.');
        $url=$i['official_source_url']??null;
        if(!is_string($url)||strlen($url)>2048||preg_match('/[\x00-\x20\x7F]/',$url))throw new CmsPageValidation('Invalid official source URL.');
        $parts=parse_url($url);
        if(!is_array($parts)||strtolower((string)($parts['scheme']??''))!=='https'||empty($parts['host'])||isset($parts['user'])||isset($parts['pass'])||filter_var($url,FILTER_VALIDATE_URL)===false)throw new CmsPageValidation('Official source URL must be HTTPS.');
        $verified=$this->dateValue($i['source_verified_at']??null,false,'source verified date');
        if($verified> (new DateTimeImmutable('today',new DateTimeZone(self::TZ)))->format('Y-m-d'))throw new CmsPageValidation('Source verified date cannot be in the future.');
        $contact=$this->text($i['public_contact']??null,200,false,'public contact',true);
        if($until!==null){
            if(!is_string($until)||!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D',$until))throw new CmsPageValidation('Invalid publication expiry.');
            $this->dateTimeValue($until);
        }
        return ['slug'=>$slug,'title'=>trim($title),'seo_title'=>$seoTitle,'seo_description'=>$seoDescription,'summary'=>$summary,'body'=>$body,'category'=>$category,'valid_until'=>$until,'provider_name'=>$provider,'eligibility_summary'=>$eligibility,'required_documents_summary'=>$documents,'opening_date'=>$opening,'closing_date'=>$closing,'official_source_url'=>$url,'public_contact'=>$contact,'source_verified_at'=>$verified];
    }

    private function dateValue(mixed $value,bool $nullable,string $field):?string
    {
        if($nullable&&($value===null||$value===''))return null;
        if(!is_string($value)||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$value))throw new CmsPageValidation('Invalid '.$field.'.');
        $date=DateTimeImmutable::createFromFormat('!Y-m-d',$value,new DateTimeZone(self::TZ));$errors=DateTimeImmutable::getLastErrors();
        if(!$date||($errors!==false&&($errors['warning_count']>0||$errors['error_count']>0))||$date->format('Y-m-d')!==$value)throw new CmsPageValidation('Invalid '.$field.'.');
        return $value;
    }

    private function dateTimeValue(string $value):void
    {
        $date=DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$value,new DateTimeZone(self::TZ));$errors=DateTimeImmutable::getLastErrors();
        if(!$date||($errors!==false&&($errors['warning_count']>0||$errors['error_count']>0))||$date->format('Y-m-d H:i:s')!==$value)throw new CmsPageValidation('Invalid publication expiry.');
    }

    private function text(mixed $value,int $max,bool $allowNewlines,string $field,bool $nullable=false):?string
    {
        if($value===null||$value===''){
            if($nullable)return null;
            throw new CmsPageValidation('Invalid '.$field.'.');
        }
        if(!is_string($value)||preg_match('//u',$value)!==1||$this->charLength($value)>$max)throw new CmsPageValidation('Invalid '.$field.'.');
        if($allowNewlines){if(preg_match('/[\x00-\x09\x0B-\x1F\x7F]/u',$value))throw new CmsPageValidation('Invalid '.$field.'.');}
        elseif(preg_match('/[\x00-\x1F\x7F]/u',$value))throw new CmsPageValidation('Invalid '.$field.'.');
        $normalized=trim($value);
        if($normalized===''){
            if($nullable)return null;
            throw new CmsPageValidation('Invalid '.$field.'.');
        }
        return $normalized;
    }

    private function normalize(array $p):array
    {
        $today=(new DateTimeImmutable('today',new DateTimeZone(self::TZ)))->format('Y-m-d');
        $opening=$p['opening_date']===null?null:(string)$p['opening_date'];
        $closing=$p['closing_date']===null?null:(string)$p['closing_date'];
        if($closing!==null&&$closing<$today)$state='CLOSED';
        elseif($opening!==null&&$opening>$today)$state='UPCOMING';
        elseif($opening!==null&&$opening<=$today&&($closing===null||$closing>=$today))$state='OPEN';
        else $state='DATE_NOT_PUBLISHED';
        return ['id'=>(int)$p['id'],'slug'=>(string)$p['slug'],'title'=>(string)$p['title'],'seo_title'=>$p['seo_title']??null,'seo_description'=>$p['seo_description']??null,'summary'=>$p['summary']===null?null:(string)$p['summary'],'body'=>(string)($p['body']??''),'page_type'=>'SCHOLARSHIP','category'=>$p['category']===null?null:(string)$p['category'],'status'=>(string)$p['status'],'published_at'=>$p['published_at']===null?null:(string)$p['published_at'],'valid_until'=>$p['valid_until']===null?null:(string)$p['valid_until'],'updated_at'=>(string)($p['updated_at']??''),'provider_name'=>(string)$p['provider_name'],'eligibility_summary'=>$p['eligibility_summary']===null?null:(string)$p['eligibility_summary'],'required_documents_summary'=>$p['required_documents_summary']===null?null:(string)$p['required_documents_summary'],'opening_date'=>$opening,'closing_date'=>$closing,'official_source_url'=>(string)$p['official_source_url'],'public_contact'=>$p['public_contact']===null?null:(string)$p['public_contact'],'source_verified_at'=>(string)$p['source_verified_at'],'scholarship_state'=>$state];
    }

    private function positiveInt(mixed $value,int $max,string $field):int
    {
        if(is_string($value)&&preg_match('/^[1-9][0-9]{0,4}$/D',$value))$value=(int)$value;
        if(!is_int($value)||$value<1||$value>$max)throw new CmsPageValidation('Invalid '.$field.'.');
        return $value;
    }

    private function charLength(string $value):int
    {
        if(preg_match('//u',$value)!==1)throw new CmsPageValidation('Invalid UTF-8 text.');
        preg_match_all('/./us',$value,$matches);return count($matches[0]);
    }
}
