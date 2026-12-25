<?php
declare(strict_types=1);

namespace Simkama\F02;

use PDO;
use InvalidArgumentException;

/**
 * Published-only read model over canonical ORMAWA/UKM master tables.
 * No personal membership, leadership, or internal approval data is selected.
 */
final class OrmawaDirectoryService
{
    public function __construct(private readonly PDO $pdo) {}

    public function publicList(array $filters=[]):array
    {
        [$page,$pageSize,$search,$type]=$this->validateFilters($filters);
        $sql=$this->unionSql();
        $where=' WHERE 1=1';
        $params=[];
        if($type!=='ALL'){$where.=' AND entity_type=:entity_type';$params['entity_type']=$type;}
        if($search!==''){
            $escaped=str_replace(['!','%','_'],['!!','!%','!_'],$search);
            $where.=" AND (name LIKE :n1 ESCAPE '!' OR summary LIKE :s1 ESCAPE '!' OR category LIKE :c1 ESCAPE '!')";
            $params+=['n1'=>'%'.$escaped.'%','s1'=>'%'.$escaped.'%','c1'=>'%'.$escaped.'%'];
        }
        $count=$this->pdo->prepare('SELECT COUNT(*) FROM ('.$sql.') directory_rows'.$where);
        foreach($params as $key=>$value)$count->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $count->execute();
        $total=(int)$count->fetchColumn();
        $offset=($page-1)*$pageSize;
        $query=$this->pdo->prepare('SELECT entity_type,entity_code,name,category,summary,published_at FROM ('.$sql.') directory_rows'.$where.' ORDER BY entity_type ASC,name ASC LIMIT :limit OFFSET :offset');
        foreach($params as $key=>$value)$query->bindValue(':'.$key,$value,PDO::PARAM_STR);
        $query->bindValue(':limit',$pageSize,PDO::PARAM_INT);
        $query->bindValue(':offset',$offset,PDO::PARAM_INT);
        $query->execute();
        return ['items'=>$query->fetchAll(PDO::FETCH_ASSOC),'page'=>$page,'page_size'=>$pageSize,'total'=>$total,'page_count'=>(int)ceil($total/$pageSize)];
    }

    public function publicDetail(string $type,string $code):?array
    {
        if(!in_array($type,['ORMAWA','UKM'],true)||$code===''||strlen($code)>50||preg_match('//u',$code)!==1)throw new InvalidArgumentException('Invalid organization identifier.');
        if($type==='ORMAWA'){
            $sql="SELECT 'ORMAWA' entity_type,o.kode_organisasi entity_code,o.nama name,o.jenis category,p.public_summary summary,p.public_description description,p.published_at
                FROM ormawa_organisasi o JOIN ormawa_public_profile p ON p.organisasi_id=o.id
                WHERE o.kode_organisasi=:code AND o.status_organisasi='AKTIF' AND p.verification_status='VERIFIED' AND p.disclosure_approved=1 AND p.publication_status='PUBLISHED' AND p.published_at<=UTC_TIMESTAMP() AND (p.valid_until IS NULL OR p.valid_until>UTC_TIMESTAMP()) LIMIT 1";
        }else{
            $sql="SELECT 'UKM' entity_type,u.kode_ukm entity_code,u.nama name,u.bidang category,p.public_summary summary,p.public_description description,p.published_at
                FROM ormawa_ukm u JOIN ormawa_public_profile p ON p.ukm_id=u.id
                WHERE u.kode_ukm=:code AND u.status_ukm='AKTIF' AND p.verification_status='VERIFIED' AND p.disclosure_approved=1 AND p.publication_status='PUBLISHED' AND p.published_at<=UTC_TIMESTAMP() AND (p.valid_until IS NULL OR p.valid_until>UTC_TIMESTAMP()) LIMIT 1";
        }
        $stmt=$this->pdo->prepare($sql);
        $stmt->bindValue(':code',$code,PDO::PARAM_STR);
        $stmt->execute();
        $row=$stmt->fetch(PDO::FETCH_ASSOC);
        return $row===false?null:$row;
    }

    private function unionSql():string
    {
        return "SELECT 'ORMAWA' entity_type,o.kode_organisasi entity_code,o.nama name,o.jenis category,p.public_summary summary,p.published_at
            FROM ormawa_organisasi o JOIN ormawa_public_profile p ON p.organisasi_id=o.id
            WHERE o.status_organisasi='AKTIF' AND p.verification_status='VERIFIED' AND p.disclosure_approved=1 AND p.publication_status='PUBLISHED' AND p.published_at<=UTC_TIMESTAMP() AND (p.valid_until IS NULL OR p.valid_until>UTC_TIMESTAMP())
            UNION ALL
            SELECT 'UKM' entity_type,u.kode_ukm entity_code,u.nama name,u.bidang category,p.public_summary summary,p.published_at
            FROM ormawa_ukm u JOIN ormawa_public_profile p ON p.ukm_id=u.id
            WHERE u.status_ukm='AKTIF' AND p.verification_status='VERIFIED' AND p.disclosure_approved=1 AND p.publication_status='PUBLISHED' AND p.published_at<=UTC_TIMESTAMP() AND (p.valid_until IS NULL OR p.valid_until>UTC_TIMESTAMP())";
    }

    private function validateFilters(array $filters):array
    {
        $search=$filters['search']??'';
        $page=$filters['page']??1;
        $pageSize=$filters['page_size']??10;
        if(!is_string($search)||strlen($search)>100||preg_match('//u',$search)!==1)throw new InvalidArgumentException('Invalid search.');
        if(is_string($page)&&preg_match('/^[1-9][0-9]{0,4}$/D',$page))$page=(int)$page;
        if(is_string($pageSize)&&preg_match('/^[1-9][0-9]{0,2}$/D',$pageSize))$pageSize=(int)$pageSize;
        if(!is_int($page)||$page<1||$page>10000||!is_int($pageSize)||$pageSize<1||$pageSize>50)throw new InvalidArgumentException('Invalid pagination.');
        $type=$filters['type']??'ALL';
        if(!is_string($type)||!in_array($type,['ALL','ORMAWA','UKM'],true))throw new InvalidArgumentException('Invalid directory type.');
        return [$page,$pageSize,trim($search),$type];
    }
}
