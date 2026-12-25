# CMS-009 — FAQ Public Directory and Discovery Foundation

Status: IMPLEMENTATION IN PROGRESS — isolated candidate  
Work ID: CMS-009  
Governance: GOV-013 ACCEPTED / CLOSED  
Production approval: NO

This module provides a read-only public FAQ directory and JSON list endpoint over existing cms_page records with page_type='FAQ'. It reuses the existing CMS-003 page lifecycle and CMS-004 canonical /pages/{slug} detail route. No new table, migration, content type, permission family or admin authoring lifecycle is introduced.

Public routes:
- GET /faq
- GET /api/v1/public/faq
- FAQ detail links use existing GET /pages/{slug}.

Only FAQ records with PUBLISHED status inside the active publication window are exposed. Search, category and pagination inputs are bounded. Public response fields exclude internal IDs, actor IDs, revisions and audit information.

Tests:
- php reconstruction/cms-009/tests/http_contract.php
- php reconstruction/cms-009/tests/mysql_public_faq.php

No official FAQ answers or contact values are seeded. No production migration, credentials, role provisioning, hosting upload or deployment is authorized.
