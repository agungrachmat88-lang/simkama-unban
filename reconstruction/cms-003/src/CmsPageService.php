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
    private const PAGE_TYPES=['GENERAL','SERVICE','PROFILE','FAQ'];

    public function __construct(private readonly PDO $pdo, private readonly AuthorizationService $authorization, private readonly AuditLogger $audit) {}
    public static function fromPdo(PDO $pdo):self { return new self($pdo,new AuthorizationService($pdo),new AuditLogger($pdo)); }

    public function createDraft(int $actorId,array $input,?string $ip=null):int
    {
        $this->authorization->require($actorId,'CMS_PAGE_CREATE',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $d=$this->validate($input); $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare("INSERT INTO cms_page(slug,title,summary,body,page_type,status,author_user_id,reviewer_user_id,published_at,valid_until,created_at,updated_at) VALUES(:slug,:title,:summary,:body,:type,'DRAFT',:actor,NULL,NULL,:until,NOW(),NOW())");
            $q->execute(['slug'=>$d['slug'],'title'=>$d['title'],'summary'=>$d['summary'],'body'=>$d['body'],'type'=>$d['page_type'],'actor'=>$actorId,'until'=>$d['valid_until']]);
            $id=(int)$this->pdo->lastInsertId();
            $this->snapshot($id,$d,'DRAFT',$actorId,'Initial draft');
            $this->audit->record($actorId,'CMS_PAGE_DRAFT_CREATED','cms_page',$id,[],$ip);
            $this->pdo->commit(); return $id;
        } catch(Throwable $e) { if($this->pdo->inTransaction())$this->pdo->rollBack(); throw $e; }
    }

    public function updateDraft(int $actorId,int $pageId,array $input,?string $ip=null):void
    {
        $this->authorization->require($actorId,'CMS_PAGE_EDIT',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        if($pageId<1)throw new CmsPageValidation('Invalid page identifier.');
        $d=$this->validate($input); $this->pdo->beginTransaction();
        try {
            $lock=$this->pdo->prepare('SELECT status FROM cms_page WHERE id=:id FOR UPDATE'); $lock->execute(['id'=>$pageId]); $row=$lock->fetch(PDO::FETCH_ASSOC);
            if(!$row)throw new CmsPageNotFound(); if($row['status']!=='DRAFT')throw new CmsPageConflict();
            $q=$this->pdo->prepare("UPDATE cms_page SET slug=:slug,title=:title,summary=:summary,body=:body,page_type=:type,valid_until=:until,updated_at=NOW() WHERE id=:id AND status='DRAFT'");
            $q->execute(['slug'=>$d['slug'],'title'=>$d['title'],'summary'=>$d['summary'],'body'=>$d['body'],'type'=>$d['page_type'],'until'=>$d['valid_until'],'id'=>$pageId]);
            if($q->rowCount()!==1)throw new CmsPageConflict();
            $this->snapshot($pageId,$d,'DRAFT',$actorId,'Draft updated');
            $this->audit->record($actorId,'CMS_PAGE_DRAFT_UPDATED','cms_page',$pageId,[],$ip);
            $this->pdo->commit();
        } catch(Throwable $e) { if($this->pdo->inTransaction())$this->pdo->rollBack(); throw $e; }
    }

    public function publish(int $actorId,int $pageId,?string $ip=null):void
    {
        $this->authorization->require($actorId,'CMS_PAGE_PUBLISH',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        if($pageId<1)throw new CmsPageValidation('Invalid page identifier.');
        $this->pdo->beginTransaction();
        try {
            $q=$this->pdo->prepare('SELECT id,slug,title,summary,body,page_type,status,author_user_id,valid_until,CASE WHEN valid_until IS NOT NULL AND valid_until<=NOW() THEN 1 ELSE 0 END AS is_expired FROM cms_page WHERE id=:id FOR UPDATE');
            $q->execute(['id'=>$pageId]); $p=$q->fetch(PDO::FETCH_ASSOC);
            if(!$p)throw new CmsPageNotFound(); if($p['status']!=='DRAFT')throw new CmsPageConflict();
            if((int)$p['author_user_id']===$actorId)throw new AuthorizationDenied('Self-publication is not allowed.');
            if((int)$p['is_expired']===1)throw new CmsPageValidation('Expiry must be in the future.');
            $u=$this->pdo->prepare("UPDATE cms_page SET status='PUBLISHED',reviewer_user_id=:actor,published_at=NOW(),updated_at=NOW() WHERE id=:id AND status='DRAFT'");
            $u->execute(['actor'=>$actorId,'id'=>$pageId]); if($u->rowCount()!==1)throw new CmsPageConflict();
            $this->snapshot($pageId,['slug'=>$p['slug'],'title'=>$p['title'],'body'=>$p['body'],'summary'=>$p['summary'],'page_type'=>$p['page_type'],'valid_until'=>$p['valid_until']],'PUBLISHED',$actorId,'Published');
            $this->audit->record($actorId,'CMS_PAGE_PUBLISHED','cms_page',$pageId,[],$ip);
            $this->pdo->commit();
        } catch(Throwable $e) { if($this->pdo->inTransaction())$this->pdo->rollBack(); throw $e; }
    }

    public function preview(int $actorId,int $pageId):array
    {
        $this->authorization->require($actorId,'CMS_PAGE_PREVIEW',self::SCOPE_TYPE,self::SCOPE_REF_TYPE,self::SCOPE_REF_ID);
        $q=$this->pdo->prepare('SELECT id,slug,title,summary,body,page_type,status FROM cms_page WHERE id=:id'); $q->execute(['id'=>$pageId]); $p=$q->fetch(PDO::FETCH_ASSOC);
        if(!$p)throw new CmsPageNotFound(); return $this->normalize($p);
    }

    public function publicBySlug(string $slug):array
    {
        if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug))throw new CmsPageNotFound();
        $q=$this->pdo->prepare("SELECT id,slug,title,summary,body,page_type,status FROM cms_page WHERE slug=:slug AND status='PUBLISHED' AND published_at<=NOW() AND (valid_until IS NULL OR valid_until>NOW()) LIMIT 1");
        $q->execute(['slug'=>$slug]); $p=$q->fetch(PDO::FETCH_ASSOC); if(!$p)throw new CmsPageNotFound(); return $this->normalize($p);
    }

    private function snapshot(int $id,array $d,string $status,int $actor,string $note):void
    {
        $q=$this->pdo->prepare('SELECT COALESCE(MAX(version_no),0)+1 FROM cms_content_revision WHERE page_id=:id'); $q->execute(['id'=>$id]); $v=(int)$q->fetchColumn();
        $q=$this->pdo->prepare('INSERT INTO cms_content_revision(page_id,version_no,slug_snapshot,title_snapshot,body_snapshot,status_snapshot,changed_by_user_id,change_note,created_at) VALUES(:id,:v,:slug,:title,:body,:status,:actor,:note,NOW())');
        $q->execute(['id'=>$id,'v'=>$v,'slug'=>$d['slug'],'title'=>$d['title'],'body'=>$d['body'],'status'=>$status,'actor'=>$actor,'note'=>$note]);
    }
    private function validate(array $i):array
    {
        $slug=$i['slug']??null;$title=$i['title']??null;$body=$i['body']??null;$summary=$i['summary']??null;$type=$i['page_type']??'GENERAL';$until=$i['valid_until']??null;
        if(!is_string($slug)||!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||strlen($slug)>220)throw new CmsPageValidation('Invalid slug.');
        if(!is_string($title)||trim($title)===''||$this->charLength($title)>200)throw new CmsPageValidation('Invalid title.');
        if(!is_string($body)||trim($body)===''||strlen($body)>100000||preg_match('//u',$body)!==1)throw new CmsPageValidation('Invalid body.');
        if($summary!==null&&(!is_string($summary)||$this->charLength($summary)>500))throw new CmsPageValidation('Invalid summary.');
        if(!is_string($type)||!in_array($type,self::PAGE_TYPES,true))throw new CmsPageValidation('Invalid page type.');
        if($until!==null){
            if(!is_string($until)||!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D',$until))throw new CmsPageValidation('Invalid expiry.');
            $date=\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$until);$errors=\DateTimeImmutable::getLastErrors();
            if(!$date||($errors!==false&&($errors['warning_count']>0||$errors['error_count']>0))||$date->format('Y-m-d H:i:s')!==$until)throw new CmsPageValidation('Invalid expiry.');
        }
            if(!is_string($until)||!preg_match('/^\\d{4}-\\d{2}-\\d{2} \\d{2}:\\d{2}:\\d{2}$/D',$until))throw new CmsPageValidation('Invalid expiry.');\n            $date=\\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$until);$errors=\\DateTimeImmutable::getLastErrors();\n            if(!$date||($errors!==false&&($errors['warning_count']>0||$errors['error_count']>0))||$date->format('Y-m-d H:i:s')!==$until)throw new CmsPageValidation('Invalid expiry.');\n        }
        return ['slug'=>$slug,'title'=>trim($title),'summary'=>$summary,'body'=>$body,'page_type'=>$type,'valid_until'=>$until];
    }
    private function charLength(string $value):int
    {
        if(preg_match('//u',$value)!==1)throw new CmsPageValidation('Invalid UTF-8 text.');
        preg_match_all('/./us',$value,$matches);
        return count($matches[0]);
    }
    private function normalize(array $p):array
    {
        return ['id'=>(int)$p['id'],'slug'=>(string)$p['slug'],'title'=>(string)$p['title'],'summary'=>$p['summary']===null?null:(string)$p['summary'],'body'=>(string)$p['body'],'page_type'=>(string)$p['page_type'],'status'=>(string)$p['status']];
    }
}
class CmsPageValidation extends RuntimeException {}
class CmsPageNotFound extends RuntimeException {}
class CmsPageConflict extends RuntimeException {}
