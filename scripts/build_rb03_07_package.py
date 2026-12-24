#!/usr/bin/env python3
"""Create a deterministic RB03-07 ZIP from explicitly allow-listed source files."""
from __future__ import annotations
import hashlib, json, zipfile
from pathlib import Path

ROOT=Path(__file__).resolve().parents[1]
DIST=ROOT/'dist'
DIST.mkdir(exist_ok=True)
INCLUDE=[
    Path('reconstruction/rb03-03'),
    Path('docs/stage-9/RB03-03-application-skeleton-module-boundaries.md'),
    Path('docs/stage-9/RB03-03-implementation-verification-report.md'),
    Path('docs/stage-9/RB03-06-isolated-test-verification-report.md'),
]
EXCLUDED_PARTS={'.git','vendor','node_modules','__pycache__'}
files=[]
for entry in INCLUDE:
    p=ROOT/entry
    if not p.exists():
        raise SystemExit(f'MISSING REQUIRED PACKAGE INPUT: {entry}')
    candidates=[p] if p.is_file() else sorted(x for x in p.rglob('*') if x.is_file())
    for f in candidates:
        rel=f.relative_to(ROOT)
        if any(part in EXCLUDED_PARTS for part in rel.parts):
            continue
        if f.name.endswith(('.env','.pem','.key')) or f.name in {'config.php','secrets.json'}:
            raise SystemExit(f'POTENTIAL SECRET FILE REFUSED: {rel}')
        data=f.read_bytes()
        files.append({'path':rel.as_posix(),'size':len(data),'sha256':hashlib.sha256(data).hexdigest()})
files.sort(key=lambda x:x['path'])
if not files:
    raise SystemExit('No package files selected')
manifest={
    'artifact_id':'ART-RB03-07-PACKAGE',
    'work_id':'P65-RB.03-07',
    'project':'SIMKAMA UNBAN',
    'version':'1.0',
    'provenance':'NEWLY_RECONSTRUCTED source snapshot; not original P64/P65 source',
    'source_commit':__import__('os').environ.get('GITHUB_SHA','UNAVAILABLE'),
    'source_branch':__import__('os').environ.get('GITHUB_REF_NAME','UNAVAILABLE'),
    'package_scope':'RB03-03 PHP scaffold, accepted architecture/verification documents, and RB03-06 verification report',
    'limitations':['No database master SQL included','No production credentials or student data included','No authentication/RBAC or production deployment claim'],
    'files':files,
}
manifest_bytes=(json.dumps(manifest,indent=2,ensure_ascii=False)+'\n').encode()
(DIST/'SIMKAMA-UNBAN-RB03-07-manifest.json').write_bytes(manifest_bytes)
archive=DIST/'SIMKAMA-UNBAN-RB03-07-baseline.zip'
with zipfile.ZipFile(archive,'w',compression=zipfile.ZIP_DEFLATED,compresslevel=9) as z:
    for item in files:
        p=ROOT/item['path']
        info=zipfile.ZipInfo(item['path'],date_time=(2026,12,24,0,0,0))
        info.compress_type=zipfile.ZIP_DEFLATED
        info.external_attr=(0o100644 & 0xFFFF)<<16
        z.writestr(info,p.read_bytes(),compress_type=zipfile.ZIP_DEFLATED,compresslevel=9)
    info=zipfile.ZipInfo('MANIFEST-SHA256.json',date_time=(2026,12,24,0,0,0))
    info.compress_type=zipfile.ZIP_DEFLATED
    info.external_attr=(0o100644 & 0xFFFF)<<16
    z.writestr(info,manifest_bytes,compress_type=zipfile.ZIP_DEFLATED,compresslevel=9)
checks=[]
for name in ['SIMKAMA-UNBAN-RB03-07-baseline.zip','SIMKAMA-UNBAN-RB03-07-manifest.json']:
    f=DIST/name
    checks.append(f'{hashlib.sha256(f.read_bytes()).hexdigest()}  {name}')
(DIST/'SIMKAMA-UNBAN-RB03-07-checksums.txt').write_text('\n'.join(checks)+'\n')
print(f'Files packaged: {len(files)}')
print(f'Archive: {archive}')
print(f'Archive SHA-256: {hashlib.sha256(archive.read_bytes()).hexdigest()}')
print(f'Manifest SHA-256: {hashlib.sha256(manifest_bytes).hexdigest()}')
