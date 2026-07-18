# Person 2 Deliverables — PAThrive Backend Feature Preparation

Weeks 1–3 output: module planning + drafts prepared **in parallel** with Person 1's Laravel/PostgreSQL/auth foundation. Nothing in here touches Person 1's files (.env, composer.json, auth, middleware, migrations, web.php) — everything is a draft to be moved/adapted into the Laravel app when Person 1 is ready.

**Branch:** `backend-feature-modules`

## Contents

| File / folder | What it is |
|---|---|
| `01-old-prototype-review.md` | Old prototype feature inventory, page→module mapping, DB fields per module, **decisions needed from Person 1 (§7)** |
| `02-participant-module.md` | Participant module: flow, fields, validation, controller plan, test scenarios |
| `03-attendance-module.md` | Attendance module: flow, unique-record rule, validation, test scenarios |
| `04-document-upload-module.md` | Document upload: fields, visibility rules, validation, test scenarios |
| `05-evaluation-forms-module.md` | Evaluation forms: question JSON shape, dynamic validation, flow, test scenarios |
| `06-week2-testing-checklist.md` | Integration test plan for Week 2 + error log template |
| `07-impact-assessment-module.md` | Impact assessment: Draft/Submitted/Reviewed flow, evaluator + EC sides, **two-strand scope flag** |
| `08-notifications-module.md` | Notifications: event → recipient → message table, bell dropdown, read/unread logic |
| `09-reports-module.md` | Dashboard cards with backend counts, report formulas, report tables, verification checklist |
| `10-public-pages-module.md` | Public pages: landing/trainings/contact, **public-vs-private data matrix**, contact form + anti-spam |
| `11-full-system-testing-checklist.md` | End-to-end acceptance pass: role matrix, core flows, edge cases, DB verification |
| `12-system-documentation.md` | System docs draft for README + thesis: tools, roles, flows, table purposes, results templates |
| `13-final-issue-list.md` | Module status matrix, open decisions for Person 1, issue log, cleanup checklist |
| `controller-drafts/` | Draft Laravel controllers (Participant, Attendance, Document, Evaluation, ImpactAssessment, Notification, Report) — adjust namespaces/models, then move to `app/Http/Controllers/` |
| `blade-drafts/` | Draft Blade views per module — assume `layouts.app` layout and resource-style route names |
| `sample-data/` | `participants.csv` (10 realistic rows) + `SampleDataSeeder.php` draft (trainings, attendance, eval form + responses, documents, impact assessments, notifications) |

## Conventions assumed in all drafts (rename freely)

- Models: `Participant`, `Training`, `Attendance`, `Document`, `EvaluationForm`, `EvaluationResponse`, `Notification`
- Routes: `participants.*`, `attendance.*`, `documents.*`, `evaluations.*`
- Role helpers: `$user->isExtensionCoordinator()`, `$user->isProjectLeader()`
- "Trainer" from the old prototype = **Project Leader** in the new system

## Status & next steps

- **Week 1 prep: done** — participants, attendance, documents, evaluations (docs 02–05 + drafts)
- **Week 2 prep: done** — impact assessment, notifications, reports (docs 07–09 + drafts)
- **Week 3 prep: done** — public pages (doc 10 + drafts), full-system test plan (11), system docs (12), final issue list (13)
- **Waiting on Person 1** — Laravel foundation, then: integrate drafts → run module tests (docs 02–10) → full-system pass (11) → fill results into 12–13
- **Open decisions for Person 1** are consolidated in `13-final-issue-list.md`
