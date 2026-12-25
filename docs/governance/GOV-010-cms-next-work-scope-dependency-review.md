# GOV-010 — CMS Next-Work Scope and Dependency Review

**Project:** SIMKAMA UNBAN  
**Work ID:** GOV-010  
**Acceptance ID:** ACC-GOV-010  
**Date:** 25 December 2026  
**Status:** REVIEW IN PROGRESS — scope/dependency decision only  
**Authority:** Internal delegated AI Product Owner; not formal university approval  
**Production approval:** NO

## 1. Objective and decision boundary

Review the accepted CMS-001 through CMS-005 baseline, verify that CMS-005 is closed, inspect the current page lifecycle and CMS authorization model, and determine the next single bounded CMS work item. This review must not reopen accepted work, implement application features, provision institutional roles, apply production migrations, or imply university approval.

**Proposed decision:** Register **CMS-006 — CMS Page Review and Approval Workflow Foundation** as the next eligible implementation work item after GOV-010 is accepted and closed. CMS-006 is limited to the page-content review lifecycle and reviewer decision controls. It is not a general news/media CMS expansion.

## 2. Baseline and closure verification

| Baseline | Verified state | Consequence |
| --- | --- | --- |
| CMS-001 | ACCEPTED / CLOSED; defines draft, review, schedule, publish, unpublish, archive and restore as the broader CMS lifecycle; reviewer role is configurable and direct publication may be configurable | Review workflow is an accepted functional requirement, but actual approval authority and policy remain unverified institutional matters. |
| CMS-002 | ACCEPTED / CLOSED; 15/15 document criteria PASS; 24 UX scenarios specified | ADM-07 defines review queue, review detail, approve/return/reject actions and comments; UX-09/10 cover return and approval. Scenarios are specification only, not prior implementation evidence. |
| CMS-003 | ACCEPTED / CLOSED; 13/13 criteria PASS; HTTP 7/7 and disposable MySQL 18/18 PASS | Implemented only DRAFT create/edit, protected preview and direct publication by an actor distinct from author. No SUBMITTED/IN_REVIEW/APPROVED/RETURNED/REJECTED states or review queue. |
| CMS-004 | ACCEPTED / CLOSED; 10/10 original and 8/8 package-hygiene correction criteria PASS | Public renderer serves only currently PUBLISHED pages. It must remain unchanged in its public visibility rule. |
| GOV-009 | ACCEPTED / CLOSED; 10/10 criteria PASS | Registered CMS-005 as the next eligible implementation item. |
| CMS-005 | ACCEPTED / CLOSED; 10/10 criteria PASS; HTTP 19/19, MySQL 25/25, Playwright Chromium 24/24; package manifest 61/61 PASS | Admin login, session rehydration, permission-aware shell, page list/detail/dashboard, draft editor, protected preview and distinct-actor publish UI are delivered. Review queue and submission workflow were explicitly excluded. |
| IAM / RBAC | AuthorizationService enforces active assignment + role permission + exact active data scope; current CMS scope constant is SYSTEM / SYSTEM / 1 in the reconstructed candidate | New review permissions can be tested only with synthetic CI identities/scopes. No production role or scope mapping may be inferred. |
| MPR | GitHub and Dropbox MPR contain GOV-009/CMS-005 records; a stale historical CMS-005 IN PROGRESS row remains in the GOV-009 block and requires reconciliation | This review will correct the register history to show CMS-005 ACCEPTED / CLOSED and register only CMS-006 as NOT STARTED. |

## 3. Objective dependency findings

### 3.1 Lifecycle gap

The current page service allows:
- DRAFT → DRAFT through edit;
- DRAFT → PUBLISHED through a separate authorized publisher;
- protected preview of existing page records;
- public read only when status is PUBLISHED and the publication window is valid.

The current service does not implement submission, reviewer assignment/claim, review queue, approve, return for revision, reject, decision comments, or review history. CMS-005 intentionally did not implement those capabilities.

### 3.2 Existing UI requirements

CMS-002 ADM-07 requires a reviewer queue with title/type/submitter/submission time/status, a protected review detail, review history/comments, and Approve / Return for Revision / Reject actions. Return/reject require a reason according to configured policy. Approval does not automatically publish unless an approved workflow policy explicitly says so.

### 3.3 Authorization and separation of duties

The existing AuthorizationService can evaluate exact permission codes against active assignments and time-valid data scope. It does not itself define the institutional reviewer authority matrix. CMS-006 must introduce least-privilege review permissions and server-side enforcement for every read and transition. UI visibility is not authorization. Submitter and reviewer must be different actors in the synthetic workflow tests. Publisher separation must preserve the existing author/publisher control; whether publisher must also differ from reviewer is a configurable policy decision and must not be invented as an institutional rule.

### 3.4 Persistence, concurrency and audit

The existing page and revision tables support revision snapshots and audit events, but the current service does not persist review decision comments, review assignment/claim, or review decision records as a dedicated model. CMS-006 must design transactional state transitions, concurrency guards, immutable revision linkage and auditable reviewer decisions. No destructive rewrite of accepted CMS-003/CMS-005 behavior is allowed.

### 3.5 Public visibility and publication policy

The public renderer must continue to expose only PUBLISHED content inside the valid publication window. SUBMITTED, IN_REVIEW, RETURNED, APPROVED and REJECTED records must never become public through list/detail/slug guessing. Approval and publication remain separate actions by default. Direct DRAFT → PUBLISHED may remain a configurable path only where an explicit workflow policy allows it; no production policy is selected in this review.

### 3.6 Candidate database and deployment boundary

The RB03-17 schema is a reconstructed technical candidate, not an approved production schema. Any CMS-006 migration must be additive, reversible where practical, idempotency/re-run behavior documented, and tested on disposable MySQL. No production migration, hosting deployment, or live institutional data is authorized.

## 4. CMS-006 proposed bounded scope

**Work ID:** CMS-006  
**Title:** CMS Page Review and Approval Workflow Foundation  
**Status:** REGISTERED / NOT STARTED only after GOV-010 is ACCEPTED / CLOSED  
**Outcome:** A controlled review lifecycle for CMS Pages, integrated with the existing CMS-005 workspace and CMS-003 page service.

Proposed transitions:
1. DRAFT → SUBMITTED by an authorized submitter.
2. SUBMITTED → IN_REVIEW by an authorized reviewer claiming the item.
3. IN_REVIEW → APPROVED by an authorized reviewer with an auditable decision.
4. IN_REVIEW → RETURNED by an authorized reviewer with a required actionable reason; author may revise and resubmit.
5. IN_REVIEW → REJECTED by an authorized reviewer with a required reason; terminal behavior and any reopen path must be explicit.
6. APPROVED → PUBLISHED only through a separate publication action that retains existing authorization, CSRF, Origin, audit and separation-of-duties controls.

Required UI/API capabilities:
- Reviewer queue with bounded pagination and supported filters.
- Protected review detail and immutable revision snapshot shown to reviewer.
- Claim/release or equivalent concurrency-safe reviewer assignment.
- Approve / Return / Reject actions with validated comments/reasons.
- Author-visible returned feedback and controlled resubmission.
- Review history/audit trail with actor, timestamp, decision and revision reference.
- Permission-aware UI integrated into existing admin workspace.
- Public renderer regression proving every non-PUBLISHED state remains inaccessible.

Proposed permission codes (subject to exact schema and naming validation in CMS-006):
- CMS_PAGE_SUBMIT
- CMS_REVIEW_QUEUE_VIEW
- CMS_PAGE_REVIEW
- CMS_PAGE_APPROVE
- CMS_PAGE_RETURN
- CMS_PAGE_REJECT
Existing CMS_PAGE_PUBLISH remains separately enforced. No permission is granted to any real account by GOV-010.

## 5. Explicit exclusions

- News, announcements, events, scholarships, achievements, organizations, banners, galleries, media upload, FAQ and navigation manager.
- Publication scheduler/cron, automatic publishing, archive/restore and bulk actions.
- Rich-text/HTML/Markdown editing, media processing and SEO manager.
- User/role administration, staff onboarding, real reviewer provisioning or official organizational scope mapping.
- Formal institutional policy, approval authority, reviewer SLA, escalation rules or signature authority.
- Official content, real student/staff data, production DB migration, production hosting, DNS/SSL, deployment or release approval.

## 6. Mandatory implementation gates for CMS-006

| Gate | Required before CMS-006 can be accepted |
| --- | --- |
| G1 — State machine | All allowed transitions and forbidden transitions are explicit, transactional, concurrency-safe and tested. |
| G2 — Authorization | Submitter/reviewer/publisher permissions are checked server-side against active assignment and exact active scope; synthetic fixtures only. |
| G3 — Separation of duties | Submitter cannot review own submission; author/publisher SoD remains; configurable reviewer/publisher distinction is not guessed. |
| G4 — Review evidence | Decision reason/comments, actor, timestamp, target revision and audit trail are persisted and protected. |
| G5 — Content integrity | Review is bound to immutable revision; edits after return create new revisions; approval cannot silently approve changed content. |
| G6 — Public isolation | Public routes and listings expose only PUBLISHED pages; all review states remain private, including direct identifier/slug attempts. |
| G7 — UX and regression | Real-browser tests cover author submit/resubmit, reviewer queue/claim/decision, permission denial, concurrency, public leakage and existing CMS-003/004/005 regression. |
| G8 — Archive and acceptance | GitHub/Dropbox source, migration, tests, CI artifacts, report and MPR are read back; acceptance is internal only; production approval remains NO. |

## 7. Risks and controls

| Risk | Control |
| --- | --- |
| Review workflow treated as official institutional policy | Keep reviewer authority, assignment, SLA and workflow mode configurable and pending external institutional verification. |
| Author self-approval | Enforce submitter/reviewer separation server-side and test forbidden transitions. |
| Reviewer decision applies to stale content | Bind decision to revision ID/version and reject stale revision submissions. |
| Approved content is accidentally public | Keep approval separate from publication; public renderer remains PUBLISHED-only. |
| Concurrent reviewers decide same item | Transactional claim/lock and conflict response; one valid decision only. |
| Legacy direct publish conflicts with review-required mode | Implement an explicit configurable workflow policy; test both supported modes in synthetic fixtures; no production default chosen. |
| Test permissions become production grants | Synthetic disposable identities only; no production seed or provisioning. |

## 8. Acceptance matrix for GOV-010

| ID | Review criterion | Result | Evidence |
| --- | --- | --- | --- |
| GOV010-AC-01 | Current GitHub/Dropbox MPR and CMS-005 final closure state verified | PASS | GitHub MPR SHA `dfcf749cc39dc0dca04e9663a3655d5f1f974b31`; Dropbox MPR revision 233; CMS-005 final report and spec/README read-back; 10/10, HTTP 19/19, MySQL 25/25, Chromium 24/24, package 61/61. |
| GOV010-AC-02 | CMS-001 lifecycle requirements reviewed | PASS | CMS-001 sections 2–3 and CMS modules: draft/review/schedule/publish/archive/restore; optional configurable reviewer role and configurable direct publication. |
| GOV010-AC-03 | CMS-002 ADM-07 and UX-09/10 review requirements reviewed | PASS | CMS-002 `docs/cms/CMS-002-admin-dashboard-public-portal-ux.md`, sections 7.7 and 12; review queue, review detail, approve/return/reject, comments and 24 scenarios. |
| GOV010-AC-04 | CMS-003 current state transitions and backend limitations inspected | PASS | Current `CmsPageService.php` and `CmsPageHttpController.php` read-back: DRAFT create/update, protected preview, direct publish with author/publisher SoD; no submission/review states. |
| GOV010-AC-05 | CMS-004 public-only rendering and package boundaries verified | PASS | CMS-004 spec and final report read-back; public route resolves through `publicBySlug()` and serves PUBLISHED only; clean-package/private-source boundary retained. |
| GOV010-AC-06 | CMS-005 delivered scope and explicit review-workflow exclusions verified | PASS | CMS-005 specification, `reconstruction/cms-005/README.md` and final acceptance report read-back; review queue/approval states/comments explicitly excluded; 10/10 acceptance. |
| GOV010-AC-07 | RBAC, SoD, revision, audit and candidate DB dependencies assessed | PASS | `AuthorizationService.php`, CMS page service/revision/audit behavior and CMS-005 disposable MySQL fixtures inspected; exact assignment/permission/scope, synthetic identities and reconstructed DB boundary preserved. |
| GOV010-AC-08 | Next work item is bounded with exclusions and implementation gates | PASS | CMS-006 page-only review workflow bounded in sections 4–7; G1–G8, risks, explicit exclusions and public-only invariant defined. |
| GOV010-AC-09 | Duplicate/open CMS-006 work and PR search completed | PASS | GitHub PR search and issue search for GOV-010/CMS-006 returned no matches; current MPR had no CMS-006 registration before this review. |
| GOV010-AC-10 | GitHub/Dropbox artifacts and MPR synchronized/read back | PENDING | Final report, archive pointers and MPR read-back. |

## 9. Final decision

Pending objective validation of GOV010-AC-01 through GOV010-AC-10. If all criteria pass, GOV-010 may be ACCEPTED / CLOSED and CMS-006 may be registered as the next eligible item in REGISTERED / NOT STARTED state. No CMS-006 implementation begins within this review.

**GOV-010 status:** REVIEW IN PROGRESS.  
**CMS-006 status:** PROPOSED — NOT REGISTERED.  
**Production approval:** NO.
