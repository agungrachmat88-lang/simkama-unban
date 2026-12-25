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
cp -a "$ROOT/assets" "$OUT/assets"
cp "$PACKAGE/_simkama_private/.htaccess" "$OUT/_simkama_private/.htaccess"
for module in rb03-16 rb03-18 rb03-19 rb03-20 rb03-21 rb03-22 rb03-28 cms-003 cms-004 cms-005; do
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
cat > "$ROOT/dist/rb03-29/PACKAGE-METADATA.txt" <<'META'
SIMKAMA UNBAN — fixed-htdocs integrated application package
Work: CMS-010 Public Navigation Management Foundation / CMS-009 FAQ Public Directory and Discovery Foundation / CMS-008 Scholarship Information Publishing Foundation / CMS-007 Agenda and Event Information Publishing Foundation / CMS-006 News and Announcements / CMS-005 admin workspace / CMS-004 public rendering / P65-RB.03-29 package candidate
Provenance: NEWLY_RECONSTRUCTED from accepted RB03-16/18/19/20/21/22/28 modules plus CMS-003 page lifecycle, CMS-004 public HTML rendering, CMS-005 admin workspace and CMS-010 navigation management.
Production approval: NO.
Database migration: Candidate CMS-006, CMS-007 and CMS-008 migrations included under private reconstruction only; NOT EXECUTED and NOT APPROVED for production.
Credentials and institutional seed data: NOT INCLUDED.
META
printf 'Package built: %s\n' "$OUT"
find "$OUT" -type f -print | sort
