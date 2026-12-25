<?php
declare(strict_types=1);

namespace Simkama\Cms007;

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

final class CmsEventService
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
        $this->authorization->require($actorId,'CMS_EVENT_CREATE',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $this->pdo->beginTransaction();
        try{
            $q=$this->pdo->prepare("INSERT INTO cms_page(slug,title,seo_title,seo_description,summary,body,page_type,category,status,author_user_id,reviewer_user_id,published_at,valid_until,created_at,updated_at) VALUES(:slug,:title,:seo_title,:seo_description,:summary,:body,'EVENT',:category,'DRAFT',:actor,NULL,NULL,:until,NOW(),NOW())");
            $q->execute(['slug'=>$d['slug'],'title'=>$d['title'],'seo_title'=>$d['seo_title'],'seo_description'=>$d['seo_description'],'summary'=>$d['summary'],'body'=>$d['body'],'category'=>$d['category'],'actor'=>$actorId,'until'=>$d['valid_until']]);
            $id=(int)$this->pdo->lastInsertId();
            $this->writeEventDetail($id,$d);
            $this->snapshot($id,$d,'DRAFT',$actorId,'Initial event draft');
            $this->audit->record($actorId,'CMS_EVENT_DRAFT_CREATED','cms_page',$id,[],$ip);
            $this->pdo->commit();
            return $id;
        }catch(Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }

    public function updateDraft(int $actorId,int $pageId,array $input,?string $ip=null):void
    {
        if($pageId<1)throw new CmsPageValidation('Invalid event identifier.');
        $d=$this->validate($input);
        $this->pdo->beginTransaction();
        try{
            $q=$this->pdo->prepare('SELECT status,page_type FROM cms_page WHERE id=:id FOR UPDATE');
            $q->execute(['id'=>$pageId]);$p=$q->fetch(PDO::FETCH_ASSOC);
            if(!$p||(string)$p['page_type']!=='EVENT')throw new CmsPageNotFound();
            $this->authorization->require($actorId,'CMS_EVENT_EDIT',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
            if($p['status']!=='DRAFT')throw new CmsPageConflict();
            $u=$this->pdo->prepare("UPDATE cms_page SET slug=:slug,title=:title,seo_title=:seo_title,seo_description=:seo_description,summary=:summary,body=:body,category=:category,valid_until=:until,updated_at=NOW() WHERE id=:id AND page_type='EVENT' AND status='DRAFT'");
            $u->execute(['slug'=>$d['slug'],'title'=>$d['title'],'seo_title'=>$d['seo_title'],'seo_description'=>$d['seo_description'],'summary'=>$d['summary'],'body'=>$d['body'],'category'=>$d['category'],'until'=>$d['valid_until'],'id'=>$pageId]);
            $this->writeEventDetail($pageId,$d);
            $this->snapshot($pageId,$d,'DRAFT',$actorId,'Event draft updated');
            $this->audit->record($actorId,'CMS_EVENT_DRAFT_UPDATED','cms_page',$pageId,[],$ip);
            $this->pdo->commit();
        }catch(Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }

    public function publish(int $actorId,int $pageId,?string $ip=null):void
    {
        if($pageId<1)throw new CmsPageValidation('Invalid event identifier.');
        $this->pdo->beginTransaction();
        try{
            $q=$this->pdo->prepare("SELECT p.*,CASE WHEN p.valid_until IS NOT NULL AND p.valid_until<=NOW() THEN 1 ELSE 0 END AS is_expired,e.event_start_at_utc,e.event_end_at_utc,e.timezone,e.venue,e.organizer,e.registration_url,e.contact_display FROM cms_page p JOIN cms_event_detail e ON e.page_id=p.id WHERE p.id=:id AND p.page_type='EVENT' FOR UPDATE");
            $q->execute(['id'=>$pageId]);$p=$q->fetch(PDO::FETCH_ASSOC);
            if(!$p)throw new CmsPageNotFound();
            $this->authorization->require($actorId,'CMS_EVENT_PUBLISH',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
            if($p['status']!=='DRAFT')throw new CmsPageConflict();
            if((int)$p['author_user_id']===$actorId)throw new AuthorizationDenied('Self-publication is not allowed.');
            if((int)$p['is_expired']===1)throw new CmsPageValidation('Publication expiry must be in the future.');
            $u=$this->pdo->prepare("UPDATE cms_page SET status='PUBLISHED',reviewer_user_id=:actor,published_at=NOW(),updated_at=NOW() WHERE id=:id AND page_type='EVENT' AND status='DRAFT'");
            $u->execute(['actor'=>$actorId,'id'=>$pageId]);
            $d=$this->rowToInput($p);
            $this->snapshot($pageId,$d,'PUBLISHED',$actorId,'Event published');
            $this->audit->record($actorId,'CMS_EVENT_PUBLISHED','cms_page',$pageId,[],$ip);
            $this->pdo->commit();
        }catch(Throwable $e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw $e;}
    }

    public function detailForAdmin(int $actorId,int $pageId):array
    {
        if($pageId<1)throw new CmsPageValidation('Invalid event identifier.');
        $this->authorization->require($actorId,'CMS_EVENT_READ',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $q=$this->pdo->prepare("SELECT p.*,e.event_start_at_utc,e.event_end_at_utc,e.timezone,e.venue,e.organizer,e.registration_url,e.contact_display FROM cms_page p JOIN cms_event_detail e ON e.page_id=p.id WHERE p.id=:id AND p.page_type='EVENT'");
        $q->execute(['id'=>$pageId]);$p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound();
        return $this->normalize($p);
    }

    public function preview(int $actorId,int $pageId):array
    {
        if($pageId<1)throw new CmsPageValidation('Invalid event identifier.');
        $this->authorization->require($actorId,'CMS_EVENT_PREVIEW',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $q=$this->pdo->prepare("SELECT p.*,e.event_start_at_utc,e.event_end_at_utc,e.timezone,e.venue,e.organizer,e.registration_url,e.contact_display FROM cms_page p JOIN cms_event_detail e ON e.page_id=p.id WHERE p.id=:id AND p.page_type='EVENT'");
        $q->execute(['id'=>$pageId]);$p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound();
        return $this->normalize($p);
    }

    public function listForAdmin(int $actorId,array $filters=[]):array
    {
        $this->authorization->require($actorId,'CMS_EVENT_READ',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $search=$filters['search']??'';$category=$filters['category']??'';$status=$filters['status']??'';
        $page=$filters['page']??1;$pageSize=$filters['page_size']??20;
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new CmsPageValidation('Invalid event search.');
        if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80)throw new CmsPageValidation('Invalid event category.');
        if(!is_string($status)||!in_array($status,['','DRAFT','PUBLISHED'],true))throw new CmsPageValidation('Invalid event status.');
        $page=$this->positiveInt($page,10000,'page');$pageSize=$this->positiveInt($pageSize,50,'page_size');
        $where="p.page_type='EVENT' AND p.status IN ('DRAFT','PUBLISHED')";$params=[];
        if($status!==''){$where.=' AND p.status=:status';$params['status']=$status;}
        if(trim($category)!==''){$where.=' AND p.category=:category';$params['category']=trim($category);}
        if(trim($search)!==''){$escaped=str_replace(['!','%','_'],['!!','!%','!_'],trim($search));$where.=" AND (p.title LIKE :title ESCAPE '!' OR p.slug LIKE :slug ESCAPE '!')";$params['title']='%'.$escaped.'%';$params['slug']='%'.$escaped.'%';}
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM cms_page p JOIN cms_event_detail e ON e.page_id=p.id WHERE {$where}");
        foreach($params as $k=>$v)$count->bindValue(':'.$k,$v,PDO::PARAM_STR);$count->execute();$total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;
        $q=$this->pdo->prepare("SELECT p.id,p.slug,p.title,p.seo_title,p.seo_description,p.summary,p.category,p.status,p.published_at,p.valid_until,p.updated_at,e.event_start_at_utc,e.event_end_at_utc,e.timezone,e.venue,e.organizer,e.registration_url,e.contact_display FROM cms_page p JOIN cms_event_detail e ON e.page_id=p.id WHERE {$where} ORDER BY e.event_start_at_utc ASC,p.id ASC LIMIT :limit OFFSET :offset");
        foreach($params as $k=>$v)$q->bindValue(':'.$k,$v,PDO::PARAM_STR);$q->bindValue(':limit',$pageSize,PDO::PARAM_INT);$q->bindValue(':offset',$offset,PDO::PARAM_INT);$q->execute();
        $items=[];foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row)$items[]=$this->normalize($row);
        return ['items'=>$items,'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    public function publicList(array $filters=[]):array
    {
        $period=$filters['period']??'upcoming';$search=$filters['search']??'';$category=$filters['category']??'';
        $page=$filters['page']??1;$pageSize=$filters['page_size']??10;
        if(!is_string($period)||!in_array($period,['upcoming','past'],true))throw new CmsPageValidation('Invalid agenda period.');
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new CmsPageValidation('Invalid agenda search.');
        if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80)throw new CmsPageValidation('Invalid agenda category.');
        $page=$this->positiveInt($page,10000,'page');$pageSize=$this->positiveInt($pageSize,50,'page_size');
        $where="p.page_type='EVENT' AND p.status='PUBLISHED' AND p.published_at<=NOW() AND (p.valid_until IS NULL OR p.valid_until>NOW())";
        $where.=$period==='past'?' AND e.event_end_at_utc<UTC_TIMESTAMP()':' AND e.event_end_at_utc>=UTC_TIMESTAMP()';
        $params=[];
        if(trim($category)!==''){$where.=' AND p.category=:category';$params['category']=trim($category);}
        if(trim($search)!==''){$escaped=str_replace(['!','%','_'],['!!','!%','!_'],trim($search));$where.=" AND (p.title LIKE :title ESCAPE '!' OR p.summary LIKE :summary ESCAPE '!')";$params['title']='%'.$escaped.'%';$params['summary']='%'.$escaped.'%';}
        $count=$this->pdo->prepare("SELECT COUNT(*) FROM cms_page p JOIN cms_event_detail e ON e.page_id=p.id WHERE {$where}");
        foreach($params as $k=>$v)$count->bindValue(':'.$k,$v,PDO::PARAM_STR);$count->execute();$total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;$order=$period==='past'?'DESC':'ASC';
        $q=$this->pdo->prepare("SELECT p.id,p.slug,p.title,p.seo_title,p.seo_description,p.summary,p.category,p.status,p.published_at,p.valid_until,CASE WHEN p.valid_until IS NOT NULL AND p.valid_until<=NOW() THEN 1 ELSE 0 END AS is_expired,e.event_start_at_utc,e.event_end_at_utc,e.timezone,e.venue,e.organizer,e.registration_url,e.contact_display FROM cms_page p JOIN cms_event_detail e ON e.page_id=p.id WHERE {$where} ORDER BY e.event_start_at_utc {$order},p.id {$order} LIMIT :limit OFFSET :offset");
        foreach($params as $k=>$v)$q->bindValue(':'.$k,$v,PDO::PARAM_STR);$q->bindValue(':limit',$pageSize,PDO::PARAM_INT);$q->bindValue(':offset',$offset,PDO::PARAM_INT);$q->execute();
        $items=[];foreach($q->fetchAll(PDO::FETCH_ASSOC) as $row)$items[]=$this->normalize($row);
        return ['items'=>$items,'period'=>$period,'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    public function publicBySlug(string $slug):array
    {
        if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug))throw new CmsPageNotFound();
        $q=$this->pdo->prepare("SELECT p.id,p.slug,p.title,p.seo_title,p.seo_description,p.summary,p.body,p.category,p.status,p.published_at,p.valid_until,e.event_start_at_utc,e.event_end_at_utc,e.timezone,e.venue,e.organizer,e.registration_url,e.contact_display FROM cms_page p JOIN cms_event_detail e ON e.page_id=p.id WHERE p.page_type='EVENT' AND p.slug=:slug AND p.status='PUBLISHED' AND p.published_at<=NOW() AND (p.valid_until IS NULL OR p.valid_until>NOW()) LIMIT 1");
        $q->execute(['slug'=>$slug]);$p=$q->fetch(PDO::FETCH_ASSOC);if(!$p)throw new CmsPageNotFound();return $this->normalize($p);
    }

    private function validate(array $i):array
    {
        $slug=$i['slug']??null;$title=$i['title']??null;$body=$i['body']??null;$summary=$i['summary']??null;$category=$i['category']??null;$until=$i['valid_until']??null;$seoTitle=$i['seo_title']??null;$seoDescription=$i['seo_description']??null;
        if(!is_string($slug)||!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||strlen($slug)>220)throw new CmsPageValidation('Invalid event slug.');
        if(!is_string($title)||trim($title)===''||$this->charLength($title)>200)throw new CmsPageValidation('Invalid event title.');
        if($seoTitle!==null&&(!is_string($seoTitle)||$this->charLength($seoTitle)>200||preg_match('//u',$seoTitle)!==1||preg_match('/[\\x00-\\x1F\\x7F]/u',$seoTitle)))throw new CmsPageValidation('Invalid SEO title.');
        if($seoDescription!==null&&(!is_string($seoDescription)||$this->charLength($seoDescription)>320||preg_match('//u',$seoDescription)!==1||preg_match('/[\\x00-\\x1F\\x7F]/u',$seoDescription)))throw new CmsPageValidation('Invalid SEO description.');
        $seoTitle=$seoTitle===null||trim($seoTitle)===''?null:trim($seoTitle);$seoDescription=$seoDescription===null||trim($seoDescription)===''?null:trim($seoDescription);
        if(!is_string($body)||trim($body)===''||strlen($body)>100000||preg_match('//u',$body)!==1)throw new CmsPageValidation('Invalid event body.');
        if($summary!==null&&(!is_string($summary)||$this->charLength($summary)>500))throw new CmsPageValidation('Invalid event summary.');
        if($category!==null){if(!is_string($category)||preg_match('//u',$category)!==1||$this->charLength(trim($category))>80||preg_match('/[\x00-\x1F\x7F]/u',$category))throw new CmsPageValidation('Invalid event category.');$category=trim($category);if($category==='')$category=null;}
        if($until!==null){if(!is_string($until)||!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D',$until))throw new CmsPageValidation('Invalid expiry.');$this->parseDateTime($until,new DateTimeZone(self::TZ));}
        $start=$this->parseDateTime($i['event_start_at']??null,new DateTimeZone(self::TZ));
        $end=$this->parseDateTime($i['event_end_at']??null,new DateTimeZone(self::TZ));
        if($end<=$start)throw new CmsPageValidation('Event end must be after start.');
        $venue=$this->text($i['venue']??null,255,false,'venue');
        $organizer=$this->text($i['organizer']??null,200,false,'organizer');
        $registration=$i['registration_url']??null;
        if($registration!==null&&$registration!==''){
            if(!is_string($registration)||strlen($registration)>2048||preg_match('/[\x00-\x20\x7F]/',$registration))throw new CmsPageValidation('Invalid registration URL.');
            $parts=parse_url($registration);
            if(!is_array($parts)||strtolower((string)($parts['scheme']??''))!=='https'||empty($parts['host'])||isset($parts['user'])||isset($parts['pass'])||filter_var($registration,FILTER_VALIDATE_URL)===false)throw new CmsPageValidation('Registration URL must be HTTPS.');
        }else{$registration=null;}
        $contact=$i['contact_display']??null;
        if($contact!==null&&$contact!=='')$contact=$this->text($contact,200,true,'contact');else $contact=null;
        return ['slug'=>$slug,'title'=>trim($title),'seo_title'=>$seoTitle,'seo_description'=>$seoDescription,'summary'=>$summary,'body'=>$body,'category'=>$category,'valid_until'=>$until,'event_start_at_utc'=>$start->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'),'event_end_at_utc'=>$end->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'),'timezone'=>self::TZ,'venue'=>$venue,'organizer'=>$organizer,'registration_url'=>$registration,'contact_display'=>$contact];
    }

    private function parseDateTime(mixed $value,DateTimeZone $zone):DateTimeImmutable
    {
        if(!is_string($value)||!preg_match('/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}(?::\d{2})?$/D',$value))throw new CmsPageValidation('Invalid event date/time.');
        $normalized=str_replace('T',' ',$value);if(strlen($normalized)===16)$normalized.=':00';
        $date=DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$normalized,$zone);$errors=DateTimeImmutable::getLastErrors();
        if(!$date||($errors!==false&&($errors['warning_count']>0||$errors['error_count']>0))||$date->format('Y-m-d H:i:s')!==$normalized)throw new CmsPageValidation('Invalid event date/time.');
        return $date;
    }

    private function text(mixed $value,int $max,bool $optional,string $field):?string
    {
        if($value===null&&$optional)return null;
        if(!is_string($value)||trim($value)===''||$this->charLength($value)>$max||preg_match('/[\x00-\x1F\x7F]/u',$value))throw new CmsPageValidation('Invalid event '.$field.'.');
        return trim($value);
    }

    private function writeEventDetail(int $id,array $d):void
    {
        $q=$this->pdo->prepare("INSERT INTO cms_event_detail(page_id,event_start_at_utc,event_end_at_utc,timezone,venue,organizer,registration_url,contact_display,created_at,updated_at) VALUES(:id,:start,:end,:timezone,:venue,:organizer,:url,:contact,NOW(),NOW()) ON DUPLICATE KEY UPDATE event_start_at_utc=VALUES(event_start_at_utc),event_end_at_utc=VALUES(event_end_at_utc),timezone=VALUES(timezone),venue=VALUES(venue),organizer=VALUES(organizer),registration_url=VALUES(registration_url),contact_display=VALUES(contact_display),updated_at=NOW()");
        $q->execute(['id'=>$id,'start'=>$d['event_start_at_utc'],'end'=>$d['event_end_at_utc'],'timezone'=>$d['timezone'],'venue'=>$d['venue'],'organizer'=>$d['organizer'],'url'=>$d['registration_url'],'contact'=>$d['contact_display']]);
    }

    private function snapshot(int $pageId,array $d,string $status,int $actor,string $note):void
    {
        $q=$this->pdo->prepare('SELECT COALESCE(MAX(version_no),0)+1 FROM cms_content_revision WHERE page_id=:id');$q->execute(['id'=>$pageId]);$version=(int)$q->fetchColumn();
        $q=$this->pdo->prepare('INSERT INTO cms_content_revision(page_id,version_no,slug_snapshot,title_snapshot,seo_title_snapshot,seo_description_snapshot,category_snapshot,body_snapshot,status_snapshot,changed_by_user_id,change_note,created_at) VALUES(:id,:version,:slug,:title,:seo_title,:seo_description,:category,:body,:status,:actor,:note,NOW())');
        $q->execute(['id'=>$pageId,'version'=>$version,'slug'=>$d['slug'],'title'=>$d['title'],'seo_title'=>$d['seo_title']??null,'seo_description'=>$d['seo_description']??null,'category'=>$d['category'],'body'=>$d['body'],'status'=>$status,'actor'=>$actor,'note'=>$note]);
        $revisionId=(int)$this->pdo->lastInsertId();
        $r=$this->pdo->prepare('INSERT INTO cms_event_revision(content_revision_id,event_start_at_utc,event_end_at_utc,timezone,venue,organizer,registration_url,contact_display,created_at) VALUES(:revision,:start,:end,:timezone,:venue,:organizer,:url,:contact,NOW())');
        $r->execute(['revision'=>$revisionId,'start'=>$d['event_start_at_utc'],'end'=>$d['event_end_at_utc'],'timezone'=>$d['timezone'],'venue'=>$d['venue'],'organizer'=>$d['organizer'],'url'=>$d['registration_url'],'contact'=>$d['contact_display']]);
    }

    private function rowToInput(array $p):array
    {
        return ['slug'=>(string)$p['slug'],'title'=>(string)$p['title'],'seo_title'=>$p['seo_title']??null,'seo_description'=>$p['seo_description']??null,'summary'=>$p['summary'],'body'=>(string)$p['body'],'category'=>$p['category'],'valid_until'=>$p['valid_until'],'event_start_at_utc'=>$p['event_start_at_utc'],'event_end_at_utc'=>$p['event_end_at_utc'],'timezone'=>$p['timezone'],'venue'=>$p['venue'],'organizer'=>$p['organizer'],'registration_url'=>$p['registration_url'],'contact_display'=>$p['contact_display']];
    }

    private function normalize(array $p):array
    {
        $zone=new DateTimeZone(self::TZ);
        $start=(new DateTimeImmutable((string)$p['event_start_at_utc'],new DateTimeZone('UTC')))->setTimezone($zone);
        $end=(new DateTimeImmutable((string)$p['event_end_at_utc'],new DateTimeZone('UTC')))->setTimezone($zone);
        $now=new DateTimeImmutable('now',new DateTimeZone('UTC'));
        $state=$now>$end?'PAST':($now<$start?'UPCOMING':'ONGOING');
        return ['id'=>(int)$p['id'],'slug'=>(string)$p['slug'],'title'=>(string)$p['title'],'seo_title'=>$p['seo_title']??null,'seo_description'=>$p['seo_description']??null,'summary'=>$p['summary']===null?null:(string)$p['summary'],'body'=>(string)($p['body']??''),'page_type'=>'EVENT','category'=>$p['category']===null?null:(string)$p['category'],'status'=>(string)$p['status'],'published_at'=>$p['published_at']===null?null:(string)$p['published_at'],'valid_until'=>$p['valid_until']===null?null:(string)$p['valid_until'],'updated_at'=>(string)($p['updated_at']??''),'event_start_at'=>$start->format('Y-m-d H:i:s'),'event_end_at'=>$end->format('Y-m-d H:i:s'),'timezone'=>self::TZ,'event_state'=>$state,'venue'=>(string)$p['venue'],'organizer'=>(string)$p['organizer'],'registration_url'=>$p['registration_url']===null?null:(string)$p['registration_url'],'contact_display'=>$p['contact_display']===null?null:(string)$p['contact_display']];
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
