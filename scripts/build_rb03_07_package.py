#!/usr/bin/env python3
"""Build a deterministic RB03-07 package from approved source and evidence."""
from __future__ import annotations
import hashlib, json, os, subprocess, zipfile
from pathlib import Path

ROOT=Path(__file__).resolve().parents[1]
SOURCE=ROOT/'source'
DIST=ROOT/'dist'
DIST.mkdir(exist_ok=True)
# (filesystem path, canonical path inside archive)
entries=[
    (SOURCE/'reconstruction/rb03-03',Path('reconstruction/rb03-03')),
    (ROOT/'docs/stage-9/RB03-03-application-skeleton-module-boundaries.md',Path('docs/stage-9/RB03-03-application-skeleton-module-boundaries.md')),
    (ROOT/'docs/stage-9/RB03-03-implementation-verification-report.md',Path('docs/stage-9/RB03-03-implementation-verification-report.md')),
    (ROOT/'docs/stage-9/RB03-06-isolated-test-verification-report.md',Path('docs/stage-9/RB03-06-isolated-test-verification-report.md')),
]
excluded={'.git','vendor','node_modules','__pycache__'}
files=[]
for source_path,archive_path in entries:
    if not source_path.exists():
        raise SystemExit(f'MISSING REQUIRED PACKAGE INPUT: {source_path.relative_to(ROOT)}')
    candidates=[source_path] if source_path.is_file() else sorted(p for p in source_path.rglob('*') if p.is_file())
    for f in candidates:
        rel=f.relative_to(source_path) if source_path.is_dir() else Path()
        arc=archive_path/rel if source_path.is_dir() else archive_path
        if any(part in excluded for part in arc.parts):
            continue
        if f.name.endswith(('.env','.pem','.key')) or f.name in {'config.php','secrets.json'}:
            raise SystemExit(f'POTENTIAL SECRET FILE REFUSED: {arc}')
        data=f.read_bytes()
        files.append({'path':arc.as_posix(),'size':len(data),'sha256':hashlib.sha256(data).hexdigest(),'source':str(f.relative_to(ROOT))})
files.sort(key=lambda x:x['path'])
if not files: raise SystemExit('No package files selected')
source_commit=subprocess.check_output(['git','-C',str(SOURCE),'rev-parse','HEAD'],text=True).strip()
manifest={
 'artifact_id':'ART-RB03-07-PACKAGE','work_id':'P65-RB.03-07','project':'SIMKAMA UNBAN','version':'1.0',
 'provenance':'NEWLY_RECONSTRUCTED source snapshot; not original P64/P65 source',
 'source_branch':'feature/railway-private-php-runner-v1.2','source_commit':source_commit,
 'evidence_branch':'main','evidence_commit':os.environ.get('GITHUB_SHA','UNAVAILABLE'),
 'package_scope':'RB03-03 PHP scaffold, accepted architecture/verification documents, and RB03-06 report',
 'limitations':['No Database Master v1.1 SQL included','No legacy database_lengkap.sql included','No production credentials or student data included','No authentication/RBAC or production deployment claim'],
 'files':files
}
manifest_bytes=(json.dumps(manifest,indent=2,ensure_ascii=False)+'\n').encode()
(DIST/'SIMKAMA-UNBAN-RB03-07-manifest.json').write_bytes(manifest_bytes)
archive=DIST/'SIMKAMA-UNBAN-RB03-07-baseline.zip'
with zipfile.ZipFile(archive,'w',compression=zipfile.ZIP_DEFLATED,compresslevel=9) as z:
 for item in files:
  p=ROOT/item['source']; info=zipfile.ZipInfo(item['path'],date_time=(2026,12,24,0,0,0))
  info.compress_type=zipfile.ZIP_DEFLATED; info.external_attr=(0o100644 & 0xFFFF)<<16
  z.writestr(info,p.read_bytes(),compress_type=zipfile.ZIP_DEFLATED,compresslevel=9)
 info=zipfile.ZipInfo('MANIFEST-SHA256.json',date_time=(2026,12,24,0,0,0))
 info.compress_type=zipfile.ZIP_DEFLATED; info.external_attr=(0o100644 & 0xFFFF)<<16
 z.writestr(info,manifest_bytes,compress_type=zipfile.ZIP_DEFLATED,compresslevel=9)
checks=[]
for name in ['SIMKAMA-UNBAN-RB03-07-baseline.zip','SIMKAMA-UNBAN-RB03-07-manifest.json']:
 f=DIST/name; checks.append(f'{hashlib.sha256(f.read_bytes()).hexdigest()}  {name}')
(DIST/'SIMKAMA-UNBAN-RB03-07-checksums.txt').write_text('\n'.join(checks)+'\n')
print('Files packaged:',len(files))
print('Source commit:',source_commit)
print('Archive SHA-256:',hashlib.sha256(archive.read_bytes()).hexdigest())
print('Manifest SHA-256:',hashlib.sha256(manifest_bytes).hexdigest())
