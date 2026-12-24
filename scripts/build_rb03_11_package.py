#!/usr/bin/env python3
"""Build RB03-11 candidate DB baseline package with static-only safeguards."""
from __future__ import annotations
import hashlib, json, re, zipfile
from pathlib import Path

ROOT=Path(__file__).resolve().parents[1]
DIST=ROOT/'dist'; DIST.mkdir(exist_ok=True)
INCLUDE=[
 'reconstruction/rb03-11/README.md',
 'reconstruction/rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql',
 'reconstruction/rb03-11/evidence/DATABASE_KEMAHASISWAAN_UNBAN_v1.0_VALIDATION.json',
 'reconstruction/rb03-11/evidence/DATA-KMH-056_v1.0_MIGRATION_SPEC.md',
 'docs/stage-9/RB03-04-domain-schema-reconciliation.md',
 'docs/stage-9/RB03-04-verification-report.md',
]
files=[]
for rel in INCLUDE:
 p=ROOT/rel
 if not p.is_file(): raise SystemExit(f'MISSING REQUIRED INPUT: {rel}')
 data=p.read_bytes()
 files.append({'path':rel,'size':len(data),'sha256':hashlib.sha256(data).hexdigest()})
sql=(ROOT/'reconstruction/rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql').read_text()
validation=json.loads((ROOT/'reconstruction/rb03-11/evidence/DATABASE_KEMAHASISWAAN_UNBAN_v1.0_VALIDATION.json').read_text())
clean=re.sub(r'/\*[\s\S]*?\*/','',sql)
clean=re.sub(r'^\s*--.*$','',clean,flags=re.M)
tables=list(re.finditer(r'CREATE\s+TABLE\s+`([^`]+)`\s*\(([\s\S]*?)\)\s*ENGINE\s*=',clean,re.I))
columns=0; pks=0; inline_fks=0; inline_indexes=0
names=[]
for m in tables:
 names.append(m.group(1))
 lines=[x.strip() for x in m.group(2).splitlines() if x.strip()]
 columns+=sum(bool(re.match(r'`[^`]+`\s+',x)) for x in lines)
 pks+=sum(bool(re.match(r'PRIMARY\s+KEY',x,re.I)) for x in lines)
 inline_fks+=sum(bool(re.search(r'FOREIGN\s+KEY',x,re.I)) for x in lines)
 inline_indexes+=sum(bool(re.match(r'(?:KEY|INDEX|UNIQUE KEY|UNIQUE INDEX)\s+',x,re.I)) for x in lines)
alter_fks=len(re.findall(r'ALTER\s+TABLE[\s\S]*?ADD\s+(?:CONSTRAINT\s+`[^`]+`\s+)?FOREIGN\s+KEY',clean,re.I))
explicit_indexes=len(re.findall(r'CREATE\s+(?:UNIQUE\s+)?INDEX\b',clean,re.I))
create_db=len(re.findall(r'\bCREATE\s+DATABASE\b',clean,re.I))
use_stmt=len(re.findall(r'^\s*USE\s+',clean,re.I|re.M))
actual={'tables':len(tables),'columns':columns,'primary_keys':pks,'foreign_keys':inline_fks+alter_fks,'inline_foreign_keys':inline_fks,'alter_foreign_keys':alter_fks,'explicit_create_indexes':explicit_indexes,'inline_indexes':inline_indexes,'create_database':create_db,'use_statements':use_stmt,'duplicate_table_names':len(names)!=len(set(names))}
expected={'tables':56,'columns':415,'primary_keys':56,'foreign_keys':53,'inline_foreign_keys':1,'alter_foreign_keys':52,'explicit_create_indexes':86,'inline_indexes':4,'create_database':0,'use_statements':0,'duplicate_table_names':False}
if actual!=expected: raise SystemExit(f'STATIC SQL STRUCTURE MISMATCH: {actual}')
for k in ('foreign_key_targets_valid','index_targets_valid'):
 if validation.get(k) is not True: raise SystemExit(f'VALIDATION RECORD DOES NOT PASS {k}')
if validation.get('runtime_mysql_mariadb_test','').startswith('NOT RUN') is False:
 raise SystemExit('Unexpected DB runtime status in validation record; review manually')
files.sort(key=lambda x:x['path'])
manifest={
 'artifact_id':'ART-RB03-11-CANDIDATE-PACKAGE','work_id':'P65-RB.03-11','version':'1.0',
 'project':'SIMKAMA UNBAN','provenance':'NEWLY_RECONSTRUCTED package; SQL is a VERIFIED_COPY of DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql',
 'not_originals':['DATABASE_MASTER_KEMAHASISWAAN_UNBAN_v1.1.sql','P64 v1.2 source','P65 v1.1 package','database_lengkap.sql'],
 'status':'CANDIDATE / NOT FROZEN / NOT EXECUTED',
 'static_sql_inventory':actual,'validation_record':validation,\n 'known_inconsistencies':[{'field':'validation_record.sha256','recorded_value':validation.get('sha256'),'copied_sql_sha256':next(x['sha256'] for x in files if x['path'].endswith('.sql')),'decision':'UNRECONCILED — field subject not identified; actual copied SQL hash is separately recorded in files[]'}],
 'limitations':['No MySQL/MariaDB runtime execution','No PDO MySQL integration','No production import/deployment','No legacy SQL merge','No institutional seed data'],
 'files':files
}
mb=(json.dumps(manifest,indent=2,ensure_ascii=False)+'\n').encode()
(DIST/'SIMKAMA-UNBAN-RB03-11-manifest.json').write_bytes(mb)
archive=DIST/'SIMKAMA-UNBAN-RB03-11-candidate-db-baseline.zip'
with zipfile.ZipFile(archive,'w',compression=zipfile.ZIP_DEFLATED,compresslevel=9) as z:
 for item in files:
  p=ROOT/item['path']; info=zipfile.ZipInfo(item['path'],date_time=(2026,12,24,0,0,0))
  info.compress_type=zipfile.ZIP_DEFLATED; info.external_attr=(0o100644 & 0xFFFF)<<16
  z.writestr(info,p.read_bytes(),compress_type=zipfile.ZIP_DEFLATED,compresslevel=9)
 info=zipfile.ZipInfo('MANIFEST-SHA256.json',date_time=(2026,12,24,0,0,0))
 info.compress_type=zipfile.ZIP_DEFLATED; info.external_attr=(0o100644 & 0xFFFF)<<16
 z.writestr(info,mb,compress_type=zipfile.ZIP_DEFLATED,compresslevel=9)
checks=[]
for name in [archive.name,'SIMKAMA-UNBAN-RB03-11-manifest.json']:
 p=DIST/name; checks.append(f'{hashlib.sha256(p.read_bytes()).hexdigest()}  {name}')
(DIST/'SIMKAMA-UNBAN-RB03-11-checksums.txt').write_text('\n'.join(checks)+'\n')
with zipfile.ZipFile(archive) as z:
 assert z.testzip() is None
 inside=json.loads(z.read('MANIFEST-SHA256.json'))
 assert inside==manifest
 for item in files:
  data=z.read(item['path'])
  assert len(data)==item['size'] and hashlib.sha256(data).hexdigest()==item['sha256'],item['path']
print('STATIC_SQL_INVENTORY:',json.dumps(actual,sort_keys=True))
print('PAYLOAD_FILES:',len(files))
print('ZIP_ENTRIES:',len(files)+1)
print('ZIP_SHA256:',hashlib.sha256(archive.read_bytes()).hexdigest())
print('MANIFEST_SHA256:',hashlib.sha256(mb).hexdigest())
print('ZIP_INTEGRITY: PASS')
print('PER_FILE_SHA256: PASS')
