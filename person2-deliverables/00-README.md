# Person 2 Deliverables — PAThrive Backend Feature Preparation

Week 1 output: module planning + drafts prepared **in parallel** with Person 1's Laravel/PostgreSQL/auth foundation. Nothing in here touches Person 1's files (.env, composer.json, auth, middleware, migrations, web.php) — everything is a draft to be moved/adapted into the Laravel app when Person 1 is ready.

**Recommended branch:** `backend-feature-modules`
**Suggested commits:**
- `git commit -m "Prepare participant and attendance module drafts"`
- `git commit -m "Prepare document and evaluation module drafts"`

## Contents

| File / folder | What it is |
|---|---|
| `01-old-prototype-review.md` | Old prototype feature inventory, page→module mapping, DB fields per module, **decisions needed from Person 1 (§7)** |
| `02-participant-module.md` | Participant module: flow, fields, validation, controller plan, test scenarios |
| `03-attendance-module.md` | Attendance module: flow, unique-record rule, validation, test scenarios |
| `04-document-upload-module.md` | Document upload: fields, visibility rules, validation, test scenarios |
| `05-evaluation-forms-module.md` | Evaluation forms: question JSON shape, dynamic validation, flow, test scenarios |
| `06-week2-testing-checklist.md` | Integration test plan for Week 2 + error log template |
| `controller-drafts/` | Draft Laravel controllers (Participant, Attendance, Document, Evaluation) — adjust namespaces/models, then move to `app/Http/Controllers/` |
| `blade-drafts/` | Draft Blade views per module — assume `layouts.app` layout and resource-style route names |
| `sample-data/` | `participants.csv` (10 realistic rows) + `SampleDataSeeder.php` draft (trainings, attendance, eval form + responses, documents) |

## Conventions assumed in all drafts (rename freely)

- Models: `Participant`, `Training`, `Attendance`, `Document`, `EvaluationForm`, `EvaluationResponse`, `Notification`
- Routes: `participants.*`, `attendance.*`, `documents.*`, `evaluations.*`
- Role helpers: `$user->isExtensionCoordinator()`, `$user->isProjectLeader()`
- "Trainer" from the old prototype = **Project Leader** in the new system

## Week 2 next steps (per deliverables plan)

- Support integration + testing of the four core modules (checklists ready)
- Prepare Impact Assessment drafts (old source: `evaluator/impact_assessment.php` — note: its table is missing from the DBML; fields recovered in `01-old-prototype-review.md` §5)
- Prepare Notifications drafts (events list + old `notifications` table already mapped)
- Prepare Reports/dashboard drafts (counts listed in the deliverables spec)
