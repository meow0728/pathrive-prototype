# Old Prototype Review — PAThrive

**Prepared by:** Person 2
**Date:** 2026-07-18
**Source:** `c:\xampp\htdocs\prototype-main` (plain PHP + PDO/MySQL prototype)
**Purpose:** Feature inventory and mapping notes so Person 1 can plan Laravel models, migrations, and routes. Nothing in the old prototype was modified.

---

## 1. How the old prototype is structured

| Folder / file | Role served | Notes |
|---|---|---|
| root `*.php` (login, signups, public pages) | Public / guest | Login, role chooser, 3 signup flows, recovery, public pages |
| `ec/` | Extension Coordinator (admin) | Full management of every module |
| `trainer/` | Trainer — **renamed "Project Leader"** in new system | Manages own trainings only |
| `beneficiary/` | Beneficiary (participant portal) | Answers evaluations, views trainings |
| `evaluator/` | Evaluator | Submits impact assessments |
| `includes/` | Shared | `config.php` (upload constants), `db.php`, `auth.php` (session guard) |
| `uploads/` | File storage | Flat folder, uniqid-prefixed filenames |
| `pathrive_db.dbml` | Schema reference | Full old MySQL schema — very useful for Person 1's migrations |

Old auth: PHP sessions, separate `users` (EC + trainer), `beneficiaries`, and evaluator accounts. New system replaces all of this with Laravel auth + RoleMiddleware (Person 1's scope — do not touch).

---

## 2. Old feature list (by role)

### Public / guest
- Landing page (`eclandingpage.php`), About, Contact (long form page), Privacy, Terms
- Public trainings listing (`trainings-public.php`)
- Login (`login.php`), role chooser (`choose-role.php`)
- Signups: beneficiary, trainer, evaluator (EC signup + account recovery too)

### Extension Coordinator (`ec/`)
- **Dashboard** — training activities table with inline status change (Proposed/Approved/Ongoing/Completed), latest uploads panel, skills-utilization averages
- **Trainings** — full CRUD, assign trainer, target participants, status workflow
- **Participants** — add/edit/delete/search/filter by training, toggle account access, auto-generated `BF...` ID number, shows linked beneficiary account + evaluation status
- **Project Leaders (`trainers.php`)** — manage trainer accounts + whitelist
- **Evaluators** — manage evaluator accounts
- **Documents** — upload (drag & drop), link to training, visibility (public / ec_trainer / private), inline visibility change, download/view/delete, search
- **Evaluations** — per-training form builder (dynamic fields JSON: text, textarea, radio, select, rating), send form (creates notifications for trainer + beneficiaries), view responses per beneficiary
- **Impact Assessment** — review evaluator submissions, change status
- **Skills Utilization** — aggregate percentages (personal use, income generation, employment, NC II cert)
- **Reports** — printable/report views
- **Notifications, Messages, Profile**

### Trainer / Project Leader (`trainer/`)
- Dashboard (own trainings), My Trainings, Participants (own trainings)
- **Attendance** — grid: rows = participants, columns = session days; "Add Day" seeds Absent rows for all participants; checkbox = Present; per-day present counts; CSV export; print stylesheet. Unique key `(training_id, participant_id, session_date)`
- Documents (own uploads), Evaluations (view forms/responses for own trainings)
- Skills Utilization forms (builder like eval forms), Learning Modules, Activity Report, Notifications, Profile

### Beneficiary (`beneficiary/`)
- Home, Training programs (browse + detail), My Profile
- **Evaluations** — answer forms sent by EC (one response per form, unique `(form_id, beneficiary_id)`)
- Skills Utilization survey answering, Impact Assessment view, Notifications

### Evaluator (`evaluator/`)
- Dashboard, Profile
- **Impact Assessment** — submit title + description + optional file (pdf/doc/docx/jpg/png, max 10 MB) linked to a **Completed** training; status set to `Submitted`; delete own submission; search own list

---

## 3. Page-to-new-module mapping

| Old page(s) | New Laravel module | Priority |
|---|---|---|
| `ec/participants.php`, `trainer/participants.php` | **Participant Management** | Week 1 |
| `trainer/attendance.php` | **Attendance Management** | Week 1 |
| `ec/documents.php`, `trainer/documents.php` | **Document Upload** | Week 1 |
| `ec/evaluations.php`, `trainer/evaluations.php`, `beneficiary/evaluations.php` | **Evaluation Forms** | Week 1 |
| `evaluator/impact_assessment.php`, `ec/impact_assessment.php`, `beneficiary/impact_assessment.php` | **Impact Assessment** | Week 2 |
| `*/notifications.php` | **Notifications** | Week 2 |
| `ec/dashboard.php`, `ec/reports.php`, `trainer/activity.php` | **Reports / Dashboard** | Week 2 |
| `eclandingpage.php`, `trainings-public.php`, `about.php`, `contact.php` | **Public pages** | Week 3 |
| `ec/trainings.php`, `trainer/trainings.php` | Training CRUD | Person 1 (foundation) |
| `login.php`, signups, `choose-role.php`, `ecrecovery.php` | Auth + roles | Person 1 (do not touch) |
| `ec/skills.php`, `trainer/skills.php`, `beneficiary/skills.php` | Skills Utilization | Future / stretch — flag for scope discussion |
| `trainer/modules.php`, `ec/messages.php` | Learning modules / messaging | Future / stretch |

---

## 4. Old PHP files that need Laravel conversion (module scope)

Core four (Week 1): `ec/participants.php`, `trainer/attendance.php`, `ec/documents.php` + `trainer/documents.php`, `ec/evaluations.php` + `beneficiary/evaluations.php`.
Week 2–3: `evaluator/impact_assessment.php`, `ec/impact_assessment.php`, all `notifications.php`, `ec/dashboard.php`, `ec/reports.php`, `trainings-public.php`, `contact.php`, `eclandingpage.php`.

Conversion pattern for every page (old → Laravel):
- inline `if ($_POST['action']...)` blocks → controller methods + FormRequest validation
- raw PDO queries → Eloquent models/relations
- `CREATE TABLE IF NOT EXISTS` inside pages (attendance, eval_forms, notifications do this!) → proper migrations (Person 1)
- `setFlash()/getFlash()` → `session()->flash()` / `->with('success', ...)`
- `require layout.php` → Blade `@extends('layouts.app')`
- `e()` helper → Blade `{{ }}` escaping
- `redirect(BASE_URL...)` → `redirect()->route(...)`

---

## 5. Old database fields per module (from `pathrive_db.dbml` + live pages)

- **participants**: full_name, id_number, training_id, beneficiary_id, barangay, municipality, phone, address, age, sex, beneficiary_type, ~~attendance varchar "0/0"~~ (drop — compute from attendance table), is_active (added ad-hoc by EC page — include in new migration)
- **attendance**: training_id, participant_id, session_date, status (Present/Absent/Late), time_in, time_out, recorded_by + **unique (training_id, participant_id, session_date)**
- **documents**: file_name (stored), original_name, file_type, file_size, visibility, training_id (nullable), uploaded_by. New system adds `file_path` (use Laravel Storage instead of flat `uploads/`)
- **eval_forms**: training_id, title, fields (JSON), created_by, sent_at — one form per training in old system
- **eval_responses**: form_id, training_id, beneficiary_id, responses (JSON), unique (form_id, beneficiary_id)
- **notifications**: user_id (nullable), role, training_id, message, link, is_read
- **impact_assessments**: evaluator_id, training_id, title, description, file_name, original_name, file_type, file_size, status, submitted_at *(table was created ad-hoc — not in DBML; fields recovered from `evaluator/impact_assessment.php`)*

---

## 6. Reusable UI patterns worth keeping

- Table columns — participants: `# | Name (+address subtext) | ID Number | Phone | Age/Sex | Training | Account status | Evaluation status | Actions`
- Attendance grid: participants × days with per-day present counter, Add Day button, CSV export, print header block
- Documents: drag-and-drop upload zone, visibility select inline in table, type icons
- Eval form builder: repeatable field rows (label / type / required / options textarea), default starter questions
- Filter row pattern: search box + select filter + Search/Clear buttons (auto-submit on select change)
- Flash alert component, status badge component, modal add/edit pattern

---

## 7. Notes / questions for Person 1

1. **Old pages create tables at runtime** (`attendance`, `eval_forms`, `notifications`, `impact_assessments`) — make sure real migrations cover these; the DBML misses `impact_assessments` and `participants.is_active`.
2. **Deliverables spec vs old prototype conflicts** — decisions needed:
   - Allowed doc types: spec says PDF, DOC, DOCX, JPG, JPEG, PNG; old code allowed pdf, docx, xlsx, jpg, jpeg, png, mp4 (no plain .doc). Drafts follow the **spec** list.
   - Visibility values: spec says Public / Restricted / Private; old used public / ec_trainer / private. Drafts use spec naming, with `restricted` ≈ old `ec_trainer`.
   - Max upload size: old = 20 MB (documents) / 10 MB (impact assessment). Drafts use **10 MB** — confirm.
   - Question types: spec says Rating, Text, Yes/No, Multiple Choice; old had text, textarea, radio, select, rating. Drafts use the spec's four (Yes/No is new; radio/select collapse into Multiple Choice).
3. **Participant `attendance` varchar column ("3/5")** in old schema is denormalized — recommend dropping it and computing from the attendance table.
4. Old system links a `participants` row to an optional `beneficiaries` account via `beneficiary_id` — keep this pattern (EC can enroll walk-ins without accounts).
5. Attendance "Add Day" seeds an Absent row for every enrolled participant — preserves empty days; recommend keeping this behavior.
6. Evaluation "send" writes notifications for the trainer + all linked beneficiaries and stamps `eval_forms.sent_at` — the notification module hook already exists here.
7. Skills Utilization + Learning Modules + Messages exist in the old prototype but are **not** in the deliverables checklist — confirm they're out of scope for this cycle.
8. Route names / controller names used in all drafts are proposals — rename freely; drafts are not wired into `web.php`.
