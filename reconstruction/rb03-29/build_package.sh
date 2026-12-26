#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
SOURCE="$ROOT/reconstruction"
PACKAGE="$ROOT/reconstruction/rb03-29/package/htdocs"
OUT="$ROOT/dist/rb03-29/htdocs"
PRIVATE="$OUT/_simkama_private/reconstruction"
rm -rf "$ROOT/dist/rb03-29"
mkdir -p "$OUT" "$PRIVATE"
cp "$PACKAGE/.htaccess" "$OUT/.htaccess"
cp "$PACKAGE/index.php" "$OUT/index.php"
cp "$ROOT/index.html" "$OUT/index.html"
cp "$ROOT/admin.html" "$OUT/admin.html"
cp "$ROOT/admin-gallery.html" "$OUT/admin-gallery.html"
cp "$ROOT/auth-test.html" "$OUT/auth-test.html"
cp -a "$ROOT/assets" "$OUT/assets"
cp "$PACKAGE/_simkama_private/.htaccess" "$OUT/_simkama_private/.htaccess"
for module in rb03-16 rb03-18 rb03-19 rb03-20 rb03-21 rb03-22 rb03-28 cms-003 cms-004 cms-005 f02; do
  test -d "$SOURCE/$module"
  cp -a "$SOURCE/$module" "$PRIVATE/$module"
done
mkdir -p "$PRIVATE/cms-006/src" "$PRIVATE/cms-006/migrations" "$PRIVATE/cms-007/src" "$PRIVATE/cms-007/migrations" "$PRIVATE/cms-008/src" "$PRIVATE/cms-008/migrations"
cp -a "$SOURCE/cms-006/src/." "$PRIVATE/cms-006/src/"
cp -a "$SOURCE/cms-006/migrations/." "$PRIVATE/cms-006/migrations/"
cp "$SOURCE/cms-006/README.md" "$PRIVATE/cms-006/README.md"
cp -a "$SOURCE/cms-007/src/." "$PRIVATE/cms-007/src/"
cp -a "$SOURCE/cms-007/migrations/." "$PRIVATE/cms-007/migrations/"
cp "$SOURCE/cms-007/README.md" "$PRIVATE/cms-007/README.md"
cp -a "$SOURCE/cms-008/src/." "$PRIVATE/cms-008/src/"
cp -a "$SOURCE/cms-008/migrations/." "$PRIVATE/cms-008/migrations/"
cp "$SOURCE/cms-008/README.md" "$PRIVATE/cms-008/README.md"
mkdir -p "$PRIVATE/cms-009/src"
cp -a "$SOURCE/cms-009/src/." "$PRIVATE/cms-009/src/"
cp "$SOURCE/cms-009/README.md" "$PRIVATE/cms-009/README.md"
mkdir -p "$PRIVATE/cms-010/src"
cp -a "$SOURCE/cms-010/src/." "$PRIVATE/cms-010/src/"
cp "$SOURCE/cms-010/README.md" "$PRIVATE/cms-010/README.md"
mkdir -p "$PRIVATE/cms-011/src" "$PRIVATE/cms-011/migrations"
cp -a "$SOURCE/cms-011/src/." "$PRIVATE/cms-011/src/"
cp -a "$SOURCE/cms-011/migrations/." "$PRIVATE/cms-011/migrations/"
cp "$SOURCE/cms-011/README.md" "$PRIVATE/cms-011/README.md"
cat > "$ROOT/dist/rb03-29/PACKAGE-METADATA.txt" <<'META'
SIMKAMA UNBAN — fixed-htdocs integrated application package
Work: CMS runtime/database compatibility repair
Provenance: reconstructed RB03-17 canonical schema candidate plus CMS-005/006/007/008 and RB03-18/21 disposable testing deltas.
Production approval: NO. Testing-only isolated schema bootstrap; existing simkama_test is preserved and never altered.
Database migration: a separate schema is provisioned only by a one-time token-guarded endpoint; no accounts, roles, permissions or student data are seeded.
Credentials: not included.
META
printf 'Package built: %s\n' "$OUT"
find "$OUT" -type f -print | sort
