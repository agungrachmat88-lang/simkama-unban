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
cp -a "$ROOT/assets" "$OUT/assets"
mkdir -p "$OUT/admin"
cp "$ROOT/admin/index.html" "$OUT/admin/index.html"
cp "$ROOT/admin/app.js" "$OUT/admin/app.js"
cp "$ROOT/admin/styles.css" "$OUT/admin/styles.css"
cp "$PACKAGE/_simkama_private/.htaccess" "$OUT/_simkama_private/.htaccess"
for module in rb03-16 rb03-18 rb03-19 rb03-20 rb03-21 rb03-22 rb03-28 cms-003 cms-004; do
  test -d "$SOURCE/$module"
  cp -a "$SOURCE/$module" "$PRIVATE/$module"
done
cat > "$ROOT/dist/rb03-29/PACKAGE-METADATA.txt" <<'META'
SIMKAMA UNBAN — fixed-htdocs integrated application package
Work: CMS-005 Admin Workspace and Page Management UI Foundation / integrated package candidate
Provenance: NEWLY_RECONSTRUCTED from accepted RB03-16/18/19/20/21/22/28 modules plus CMS-003 page management, CMS-004 public HTML rendering and CMS-005 admin workspace.
Production approval: NO.
Database migration: NOT INCLUDED OR EXECUTED.
Credentials and institutional seed data: NOT INCLUDED.
META
printf 'Package built: %s\n' "$OUT"
find "$OUT" -type f -print | sort
