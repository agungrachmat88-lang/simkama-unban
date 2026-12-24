#!/usr/bin/env python3
from pathlib import Path
import hashlib,json
ROOT=Path(__file__).resolve().parents[1]
base=ROOT/'reconstruction/rb03-12/evidence/DATA-KMH-056_v1.0_DDL_MYSQL_MARIADB.sql'
consolidated=ROOT/'reconstruction/rb03-11/source/DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql'
validation=ROOT/'reconstruction/rb03-11/evidence/DATABASE_KEMAHASISWAAN_UNBAN_v1.0_VALIDATION.json'
for p in (base,consolidated,validation):
 if not p.is_file(): raise SystemExit(f'MISSING INPUT: {p.relative_to(ROOT)}')
sha=lambda p: hashlib.sha256(p.read_bytes()).hexdigest()
record=json.loads(validation.read_text())
embedded=record.get('sha256')
result={
 'work_id':'P65-RB.03-12',
 'status':'EVIDENCE_RECONCILIATION',
 'inputs':{
  'DATA-KMH-056_v1.0_DDL_MYSQL_MARIADB.sql':{'size':base.stat().st_size,'sha256':sha(base)},
  'DATABASE_KEMAHASISWAAN_UNBAN_v1.0.sql':{'size':consolidated.stat().st_size,'sha256':sha(consolidated)},
  'DATABASE_KEMAHASISWAAN_UNBAN_v1.0_VALIDATION.json':{'size':validation.stat().st_size,'sha256':sha(validation)}
 },
 'embedded_validation_sha256':embedded,
 'matches':{
  'embedded_matches_base_ddl':embedded==sha(base),
  'embedded_matches_consolidated_sql':embedded==sha(consolidated),
  'embedded_matches_validation_json':embedded==sha(validation)
 },
 'decision':'MATCHED_TO_BASE_DDL' if embedded==sha(base) else ('MATCHED_TO_CONSOLIDATED_SQL' if embedded==sha(consolidated) else ('MATCHED_TO_VALIDATION_JSON' if embedded==sha(validation) else 'UNRESOLVED_SUBJECT')),
 'limitations':['Hash provenance only; no MySQL/MariaDB execution.','Does not recover original Database Master v1.1 SQL or manifest.']
}
out=ROOT/'dist'/'RB03-12-checksum-reconciliation.json'
out.parent.mkdir(exist_ok=True)
out.write_text(json.dumps(result,indent=2,ensure_ascii=False)+'\n')
print(json.dumps(result,indent=2,ensure_ascii=False))
