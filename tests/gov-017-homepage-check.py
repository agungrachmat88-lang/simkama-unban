#!/usr/bin/env python3
"""Static acceptance checks for GOV-017 public homepage."""
from pathlib import Path
import re
import sys

root = Path(__file__).resolve().parents[1]
html = (root / "index.html").read_text(encoding="utf-8")
css = (root / "assets/style.css").read_text(encoding="utf-8")
js = (root / "assets/app.js").read_text(encoding="utf-8")

checks = []

def check(name, condition):
    checks.append((name, bool(condition)))

check("Indonesian document and viewport metadata", '<html lang="id">' in html and 'name="viewport"' in html)
check("Institutional title and description", "SIMKAMA UNBAN" in html and 'name="description"' in html)
check("Concept B hero and primary action", 'id="hero-title"' in html and "Berkembang," in html and 'href="#layanan"' in html)
stats = re.findall(r'<strong class="stat-value" data-stat="([^"]+)">([^<]+)</strong>', html)
check("Exactly three neutral university statistics", len(stats) == 3 and all(value.strip() == "—" for _, value in stats))
check("Statistics source is transparently disclosed", "Admin Kemahasiswaan" in html and "Angka resmi" in html)
cards = re.findall(r'<a class="service-card"[\s\S]*?</a>', html)
check("Six image-led service cards", len(cards) == 6 and all("<img" in card and 'alt="' in card for card in cards))
check("Service cards contain action labels", len(cards) == 6 and all("service-action" in card for card in cards))
check("No dead portal anchors or empty links", 'href="#portal"' not in html and 'href="#"' not in html)
routes = ["/news", "/announcements", "/agenda", "/beasiswa", "/faq"]
check("Existing public routes remain linked", all(f'href="{route}"' in html for route in routes))
images = re.findall(r'<img\b[^>]*>', html, flags=re.I)
check("All images have alt text and lazy/eager loading", len(images) >= 7 and all(re.search(r'\balt="[^"]+"', image) and re.search(r'\bloading="(?:lazy|eager)"', image) for image in images))
check("Responsive tablet and mobile breakpoints", "@media (max-width: 900px)" in css and "@media (max-width: 980px)" in css and "@media (max-width: 760px)" in css and "@media (max-width: 520px)" in css)
check("Visible focus and reduced-motion support", ":focus-visible" in css and "prefers-reduced-motion" in css)
check("Accessible mobile menu state", 'aria-controls="links"' in html and 'aria-expanded="false"' in html and "aria-expanded" in js and "Escape" in js)
check("Missing optional #info listener defect removed", "getElementById('info')" not in js and 'getElementById("info")' not in js)
check("Image failure fallback is implemented", 'data-fallback' in html and "has-image-fallback" in js and ".has-image-fallback" in css)
check("No real or fabricated student totals", all(value.strip() == "—" for _, value in stats) and "data-stat" in html)


check("Approved public navigation sections are represented", all(f'href="#{anchor}"' in html for anchor in ["profil", "informasi", "pengembangan", "alumni", "layanan", "sumber-daya", "aspirasi", "kontak"]))
profile = re.search(r'<section[^>]*id="profil"[^>]*>[\s\S]*?</section>', html)
check("Institutional profile is distinct from the SIMKAMA portal introduction", bool(profile) and "PROFIL KEMAHASISWAAN" in profile.group(0) and "Profil resmi belum dipublikasikan" in profile.group(0) and 'id="tentang-simkama"' in html)
check("Organization and UKM directory has an explicit safe empty state", 'id="organisasi"' in html and "Profil organisasi akan ditampilkan" in html)
check("Achievement showcase is verification-gated", 'id="prestasi"' in html and "setelah diverifikasi" in html)
check("Gallery preview has a publication-gated empty state", 'id="galeri"' in html and "setelah diunggah, diperiksa, dan dipublikasikan" in html)
check("Scholarship information remains linked to existing public route", 'id="beasiswa"' in html and 'href="/beasiswa"' in html)
check("Contact information is not fabricated", 'id="kontak"' in html and "belum dipublikasikan" in html)
check("Alumni feature has a verified-publication empty state", 'id="alumni"' in html and "Informasi alumni belum dipublikasikan" in html)
check("Public downloads are not fabricated or exposed", 'id="unduhan"' in html and "Belum ada dokumen publik" in html)
check("Portal search is explicitly unavailable until a public index exists", 'id="pencarian"' in html and "Pencarian belum diaktifkan" in html)
aspiration = re.search(r'<section[^>]*id="aspirasi"[^>]*>[\s\S]*?</section>', html)
check("Aspirations/complaints do not collect data before privacy governance", bool(aspiration) and "Kanal aspirasi belum diaktifkan" in aspiration.group(0) and "<form" not in aspiration.group(0))
check("Service cards target verified routes or actual homepage anchors", all(href in html for href in ['href="/news"', 'href="/announcements"', 'href="/agenda"', 'href="/beasiswa"', 'href="#organisasi"', 'href="#prestasi"']))
check("No unsupported online transaction claims", "Portal hanya menampilkan transaksi daring jika modul layanannya telah tersedia." in html)

failed = [name for name, passed in checks if not passed]
for name, passed in checks:
    print(("PASS" if passed else "FAIL") + " | " + name)
print(f"RESULT | {len(checks) - len(failed)}/{len(checks)} checks passed")
if failed:
    sys.exit(1)
