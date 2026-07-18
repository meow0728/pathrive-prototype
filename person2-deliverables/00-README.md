# Person 2 Deliverables — PAThrive Backend Feature Preparation

Week 1 + Week 2 output: module planning + drafts prepared **in parallel** with Person 1's Laravel/PostgreSQL/auth foundation. Nothing in here touches Person 1's files (.env, composer.json, auth, middleware, migrations, web.php) — everything is a draft to be moved/adapted into the Laravel app when Person 1 is ready.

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
- **Waiting on Person 1** — Laravel foundation, then integration + testing per `06-week2-testing-checklist.md` and each module doc's test scenarios
- **Week 3** — full system testing support, public pages backend prep (landing page, public trainings, contact form), documentation, final cleanup
