<?php
declare(strict_types=1);

namespace Simkama\Cms010;

use PDO;
use RuntimeException;
use Simkama\Security\AuditLogger;
use Simkama\Security\AuthorizationService;
use Simkama\Security\AuthorizationDenied;
use Throwable;

final class CmsNavigationValidation extends RuntimeException {}
final class CmsNavigationNotFound extends RuntimeException {}

final class CmsNavigationService
{
    private const NAV_CODE = 'PRIMARY';
    private const SCOPE_TYPE = 'SYSTEM';
    private const SCOPE_REF_TYPE = 'SYSTEM';
    private const SCOPE_REF_ID = 1;
    private const ROUTES = ['/', '/news', '/announcements', '/agenda', '/beasiswa', '/faq'];
    private const MAX_ITEMS = 50;
    private const MAX_DEPTH = 2;

    public function __construct(
        private readonly PDO $pdo,
        private readonly AuthorizationService $authorization,
        private readonly AuditLogger $audit,
        private readonly array $externalHostAllowlist = []
    ) {}

    public static function fromPdo(PDO $pdo, array $externalHostAllowlist = []): self
    {
        return new self($pdo, new AuthorizationService($pdo), new AuditLogger($pdo), $externalHostAllowlist);
    }

    public function listForAdmin(int $actorId): array
    {
        $this->authorization->require($actorId, 'CMS_NAVIGATION_READ', self::SCOPE_TYPE, self::SCOPE_REF_TYPE, self::SCOPE_REF_ID);
        $nav = $this->findPrimary();
        if ($nav === null) return ['navigation'=>null,'items'=>[]];
        $q = $this->pdo->prepare('SELECT id,navigation_id,parent_item_id,page_id,label,target_type,target_value,sort_order,is_visible FROM cms_navigation_item WHERE navigation_id=:nav ORDER BY parent_item_id IS NOT NULL,CASE WHEN parent_item_id IS NULL THEN 0 ELSE parent_item_id END,sort_order,id');
        $q->execute(['nav'=>$nav['id']]);
        $items = [];
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $items[] = [
                'id'=>(string)$row['id'],
                'parent_item_id'=>$row['parent_item_id']===null?null:(string)$row['parent_item_id'],
                'page_id'=>$row['page_id']===null?null:(string)$row['page_id'],
                'label'=>(string)$row['label'],
                'target_type'=>(string)$row['target_type'],
                'target_value'=>$row['target_value']===null?null:(string)$row['target_value'],
                'sort_order'=>(int)$row['sort_order'],
                'is_visible'=>(bool)$row['is_visible'],
                'target_valid'=>$this->targetIsValid((string)$row['target_type'],$row['page_id']===null?null:(int)$row['page_id'],$row['target_value']===null?null:(string)$row['target_value'])
            ];
        }
        return ['navigation'=>['code'=>self::NAV_CODE,'name'=>(string)$nav['name'],'status'=>(string)$nav['status']],'items'=>$items];
    }

    public function saveItem(int $actorId, array $input, ?string $ip = null): int
    {
        $this->authorization->require($actorId, 'CMS_NAVIGATION_MANAGE', self::SCOPE_TYPE, self::SCOPE_REF_TYPE, self::SCOPE_REF_ID);
        $d = $this->validate($input);
        $this->pdo->beginTransaction();
        try {
            $nav = $this->findPrimary(true);
            if ($nav === null) {
                $q = $this->pdo->prepare("INSERT INTO cms_navigation(nav_code,name,status,created_at,updated_at) VALUES('PRIMARY','Navigasi Utama','ACTIVE',NOW(),NOW())");
                $q->execute();
                $navId = (int)$this->pdo->lastInsertId();
            } else {
                if ($nav['status'] !== 'ACTIVE') throw new CmsNavigationValidation('Primary navigation is not active.');
                $navId = (int)$nav['id'];
            }

            $count = $this->pdo->prepare('SELECT COUNT(*) FROM cms_navigation_item WHERE navigation_id=:nav');
            $count->execute(['nav'=>$navId]);
            $total = (int)$count->fetchColumn();

            $existing = null;
            if ($d['id'] !== null) {
                $q = $this->pdo->prepare('SELECT id,navigation_id,parent_item_id,label FROM cms_navigation_item WHERE id=:id FOR UPDATE');
                $q->execute(['id'=>$d['id']]);
                $existing = $q->fetch(PDO::FETCH_ASSOC) ?: null;
                if ($existing === null || (int)$existing['navigation_id'] !== $navId) throw new CmsNavigationNotFound();
            } elseif ($total >= self::MAX_ITEMS) {
                throw new CmsNavigationValidation('Navigation item limit reached.');
            }

            $parentId = $d['parent_item_id'];
            if ($parentId !== null) {
                if ($parentId === $d['id']) throw new CmsNavigationValidation('An item cannot be its own parent.');
                $q = $this->pdo->prepare('SELECT id,parent_item_id FROM cms_navigation_item WHERE id=:id AND navigation_id=:nav FOR UPDATE');
                $q->execute(['id'=>$parentId,'nav'=>$navId]);
                $parent = $q->fetch(PDO::FETCH_ASSOC);
                if (!$parent) throw new CmsNavigationValidation('Parent must belong to the same navigation.');
                if ($parent['parent_item_id'] !== null) throw new CmsNavigationValidation('Navigation depth is limited to root plus one child level.');
                if ($d['id'] !== null) {
                    $children = $this->pdo->prepare('SELECT COUNT(*) FROM cms_navigation_item WHERE parent_item_id=:id');
                    $children->execute(['id'=>$d['id']]);
                    if ((int)$children->fetchColumn() > 0) throw new CmsNavigationValidation('An item with children must remain at root level.');
                }
            }

            $this->assertNoDuplicateLabel($navId, $parentId, $d['label'], $d['id']);
            $this->assertTarget($d['target_type'], $d['page_id'], $d['target_value']);

            if ($d['id'] === null) {
                $q = $this->pdo->prepare('INSERT INTO cms_navigation_item(navigation_id,parent_item_id,page_id,label,target_type,target_value,sort_order,is_visible) VALUES(:nav,:parent,:page,:label,:type,:target,:sort,:visible)');
                $q->execute(['nav'=>$navId,'parent'=>$parentId,'page'=>$d['page_id'],'label'=>$d['label'],'type'=>$d['target_type'],'target'=>$d['target_value'],'sort'=>$d['sort_order'],'visible'=>$d['is_visible']?1:0]);
                $id = (int)$this->pdo->lastInsertId();
                $event = 'CMS_NAVIGATION_ITEM_CREATED';
            } else {
                $q = $this->pdo->prepare('UPDATE cms_navigation_item SET parent_item_id=:parent,page_id=:page,label=:label,target_type=:type,target_value=:target,sort_order=:sort,is_visible=:visible WHERE id=:id AND navigation_id=:nav');
                $q->execute(['parent'=>$parentId,'page'=>$d['page_id'],'label'=>$d['label'],'type'=>$d['target_type'],'target'=>$d['target_value'],'sort'=>$d['sort_order'],'visible'=>$d['is_visible']?1:0,'id'=>$d['id'],'nav'=>$navId]);
                if ($q->rowCount() < 0) throw new CmsNavigationValidation('Navigation update failed.');
                $id = $d['id'];
                $event = 'CMS_NAVIGATION_ITEM_UPDATED';
            }
            $this->pdo->prepare('UPDATE cms_navigation SET updated_at=NOW() WHERE id=:id')->execute(['id'=>$navId]);
            $this->audit->record($actorId,$event,'cms_navigation_item',$id,[], $ip);
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function publicNavigation(): array
    {
        $nav = $this->findPrimary();
        if ($nav === null || $nav['status'] !== 'ACTIVE') return ['items'=>[]];
        $q = $this->pdo->prepare('SELECT id,parent_item_id,page_id,label,target_type,target_value,sort_order FROM cms_navigation_item WHERE navigation_id=:nav AND is_visible=1 ORDER BY parent_item_id IS NOT NULL,CASE WHEN parent_item_id IS NULL THEN 0 ELSE parent_item_id END,sort_order,id');
        $q->execute(['nav'=>$nav['id']]);
        $rows = $q->fetchAll(PDO::FETCH_ASSOC);
        $byId = [];
        foreach ($rows as $row) {
            $id = (int)$row['id'];
            $parent = $row['parent_item_id']===null?null:(int)$row['parent_item_id'];
            $href = $this->resolvePublicTarget((string)$row['target_type'],$row['page_id']===null?null:(int)$row['page_id'],$row['target_value']===null?null:(string)$row['target_value']);
            if ($href === null) continue;
            $byId[$id] = ['id'=>$id,'parent'=>$parent,'item'=>['label'=>(string)$row['label'],'href'=>$href,'children'=>[]]];
        }
        $result = [];
        foreach ($byId as $entry) {
            if ($entry['parent'] === null) {
                $result[$entry['id']] = $entry['item'];
                continue;
            }
            if (isset($result[$entry['parent']])) $result[$entry['parent']]['children'][] = $entry['item'];
        }
        return ['items'=>array_values($result)];
    }

    private function findPrimary(bool $lock = false): ?array
    {
        $sql = "SELECT id,nav_code,name,status FROM cms_navigation WHERE nav_code='PRIMARY' LIMIT 1".($lock?' FOR UPDATE':'');
        $q = $this->pdo->query($sql);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function validate(array $input): array
    {
        $allowed = ['id','parent_item_id','page_id','label','target_type','target_value','sort_order','is_visible'];
        if (array_diff(array_keys($input),$allowed)) throw new CmsNavigationValidation('Unexpected navigation fields.');
        $id = $this->optionalId($input['id']??null);
        $parent = $this->optionalId($input['parent_item_id']??null);
        $page = $this->optionalId($input['page_id']??null);
        $label = $input['label']??null;
        $type = $input['target_type']??null;
        $target = $input['target_value']??null;
        $sort = $input['sort_order']??0;
        $visible = $input['is_visible']??true;
        if (!is_string($label) || preg_match('//u',$label)!==1 || trim($label)==='' || mb_strlen(trim($label),'UTF-8')>120) throw new CmsNavigationValidation('Invalid navigation label.');
        if (!is_string($type) || !in_array($type,['ROUTE','PAGE','EXTERNAL'],true)) throw new CmsNavigationValidation('Invalid target type.');
        if ($target !== null && !is_string($target)) throw new CmsNavigationValidation('Invalid target value.');
        if (!is_int($sort) || $sort<0 || $sort>1000) throw new CmsNavigationValidation('Invalid sort order.');
        if (!is_bool($visible)) throw new CmsNavigationValidation('Invalid visibility flag.');
        return ['id'=>$id,'parent_item_id'=>$parent,'page_id'=>$page,'label'=>trim($label),'target_type'=>$type,'target_value'=>$target,'sort_order'=>$sort,'is_visible'=>$visible];
    }

    private function optionalId(mixed $value): ?int
    {
        if ($value===null || $value==='') return null;
        if (is_int($value) && $value>0) return $value;
        if (is_string($value) && preg_match('/^[1-9][0-9]{0,17}$/D',$value)) {
            $id=filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
            if ($id!==false) return $id;
        }
        throw new CmsNavigationValidation('Invalid identifier.');
    }

    private function assertTarget(string $type, ?int $pageId, ?string $target): void
    {
        if ($type==='ROUTE') {
            if ($pageId!==null || !is_string($target) || !in_array($target,self::ROUTES,true)) throw new CmsNavigationValidation('Route is not allowlisted.');
            return;
        }
        if ($type==='PAGE') {
            if ($pageId===null || $target!==null) throw new CmsNavigationValidation('PAGE target requires page_id and no target_value.');
            $q=$this->pdo->prepare("SELECT 1 FROM cms_page WHERE id=:id AND page_type IN ('GENERAL','SERVICE','PROFILE','FAQ') AND status='PUBLISHED' AND published_at<=NOW() AND (valid_until IS NULL OR valid_until>NOW()) LIMIT 1");
            $q->execute(['id'=>$pageId]);
            if (!$q->fetchColumn()) throw new CmsNavigationValidation('Page target is not publicly eligible.');
            return;
        }
        if ($pageId!==null || !is_string($target) || !$this->validExternal($target)) throw new CmsNavigationValidation('External target must be HTTPS and allowlisted.');
    }

    private function validExternal(string $target): bool
    {
        if ($target==='' || strlen($target)>500 || preg_match('/[\x00-\x20\\\\]/',$target) || str_starts_with($target,'//')) return false;
        $parts=parse_url($target);
        if (!is_array($parts) || strtolower((string)($parts['scheme']??''))!=='https' || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) return false;
        $host=strtolower(rtrim((string)$parts['host'],'.'));
        $allow=array_map(static fn($h)=>strtolower(rtrim((string)$h,'.')),$this->externalHostAllowlist);
        return in_array($host,$allow,true);
    }

    private function targetIsValid(string $type, ?int $pageId, ?string $target): bool
    {
        try { $this->assertTarget($type,$pageId,$target); return true; } catch (Throwable) { return false; }
    }

    private function resolvePublicTarget(string $type, ?int $pageId, ?string $target): ?string
    {
        try { $this->assertTarget($type,$pageId,$target); } catch (Throwable) { return null; }
        if ($type==='PAGE') {
            $q=$this->pdo->prepare('SELECT slug FROM cms_page WHERE id=:id');
            $q->execute(['id'=>$pageId]);
            $slug=$q->fetchColumn();
            return is_string($slug)?'/pages/'.$slug:null;
        }
        return $target;
    }

    private function assertNoDuplicateLabel(int $navId, ?int $parentId, string $label, ?int $excludeId): void
    {
        $sql='SELECT id FROM cms_navigation_item WHERE navigation_id=:nav AND parent_item_id '.($parentId===null?'IS NULL':'=:parent').' AND LOWER(label)=LOWER(:label)';
        if ($excludeId!==null) $sql.=' AND id<>:exclude';
        $sql.=' LIMIT 1';
        $q=$this->pdo->prepare($sql);
        $params=['nav'=>$navId,'label'=>$label];
        if ($parentId!==null) $params['parent']=$parentId;
        if ($excludeId!==null) $params['exclude']=$excludeId;
        $q->execute($params);
        if ($q->fetchColumn()) throw new CmsNavigationValidation('Duplicate label at the same hierarchy level.');
    }
}
