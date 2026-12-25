<?php
declare(strict_types=1);
namespace Simkama\\F02;
use PDO;
use InvalidArgumentException;

/** Public projection intentionally excludes all student identity and evidence fields. */
final class AchievementDirectoryService
{
 public function __construct(private readonly PDO $pdo) {}
 public function publicList(array $filters=[]):array
 {
  [$page,$size,$search]=$this->filters($filters);
  $where=" WHERE m.status_verifikasi='VERIFIED' AND p.evidence_review_status='VERIFIED' AND p.disclosure_status='APPROVED' AND p.publication_status='PUBLISHED' AND p.published_at<=UTC_TIMESTAMP() AND (p.valid_until IS NULL OR p.valid_until>UTC_TIMESTAMP()) AND p.withdrawn_at IS NULL";
  $params=[];
  if($search!==''){
   $q=str_replace(['!','%','_'],['!!','!%','!_'],$search);
   $where.=" AND (m.nama_prestasi LIKE :t ESCAPE '!' OR m.level_prestasi LIKE :l ESCAPE '!' OR m.penyelenggara LIKE :o ESCAPE '!' OR p.public_summary LIKE :s ESCAPE '!')";
   $params=['t'=>'%'.$q.'%','l'=>'%'.$q.'%','o'=>'%'.$q.'%','s'=>'%'.$q.'%'];
  }
  $base=" FROM mahasiswa_prestasi m JOIN mahasiswa_prestasi_publication p ON p.prestasi_id=m.id".$where;
  $count=$this->pdo->prepare('SELECT COUNT(*)'.$base);
  foreach($params as $k=>$v)$count->bindValue(':'.$k,$v,PDO::PARAM_STR);
  $count->execute();$total=(int)$count->fetchColumn();
  $sql="SELECT p.public_slug,m.nama_prestasi,m.level_prestasi,m.penyelenggara,m.tanggal_prestasi,p.public_summary".$base." ORDER BY m.tanggal_prestasi DESC,p.public_slug ASC LIMIT :lim OFFSET :off";
  $stmt=$this->pdo->prepare($sql);
  foreach($params as $k=>$v)$stmt->bindValue(':'.$k,$v,PDO::PARAM_STR);
  $stmt->bindValue(':lim',$size,PDO::PARAM_INT);$stmt->bindValue(':off',($page-1)*$size,PDO::PARAM_INT);$stmt->execute();
  return ['items'=>$stmt->fetchAll(PDO::FETCH_ASSOC),'page'=>$page,'page_size'=>$size,'total'=>$total,'page_count'=>(int)ceil($total/$size)];
 }
 public function publicDetail(string $slug):?array
 {
  if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||strlen($slug)>120)throw new InvalidArgumentException('Invalid public slug.');
  $sql="SELECT p.public_slug,m.nama_prestasi,m.level_prestasi,m.penyelenggara,m.tanggal_prestasi,p.public_summary
   FROM mahasiswa_prestasi m JOIN mahasiswa_prestasi_publication p ON p.prestasi_id=m.id
   WHERE p.public_slug=:slug AND m.status_verifikasi='VERIFIED' AND p.evidence_review_status='VERIFIED' AND p.disclosure_status='APPROVED' AND p.publication_status='PUBLISHED' AND p.published_at<=UTC_TIMESTAMP() AND (p.valid_until IS NULL OR p.valid_until>UTC_TIMESTAMP()) AND p.withdrawn_at IS NULL LIMIT 1";
  $s=$this->pdo->prepare($sql);$s->bindValue(':slug',$slug,PDO::PARAM_STR);$s->execute();$r=$s->fetch(PDO::FETCH_ASSOC);return $r===false?null:$r;
 }
 private function filters(array $f):array
 {
  $q=$f['search']??'';$p=$f['page']??1;$z=$f['page_size']??10;
  if(!is_string($q)||strlen($q)>100||preg_match('//u',$q)!==1)throw new InvalidArgumentException('Invalid search.');
  if(is_string($p)&&preg_match('/^[1-9][0-9]{0,4}$/D',$p))$p=(int)$p;
  if(is_string($z)&&preg_match('/^[1-9][0-9]{0,2}$/D',$z))$z=(int)$z;
  if(!is_int($p)||$p<1||$p>10000||!is_int($z)||$z<1||$z>50)throw new InvalidArgumentException('Invalid pagination.');
  return [$p,$z,trim($q)];
 }
}
