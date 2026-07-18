# PAThrive System Documentation (Draft)

**Purpose:** source material for the final README and thesis/system documentation chapters. Sections marked *(fill after testing)* get completed during Week 3 integration.

## 1. System overview

PAThrive is the Extension Training Management & Skills Utilization Tracking System of the College of Industrial Technology, Southern Luzon State University. It manages the full extension training lifecycle: program announcement → beneficiary enrollment → attendance tracking → evaluation → impact assessment → reporting.

## 2. Backend tools used

| Tool | Role in the system |
|---|---|
| PHP 8.x + Laravel | application framework (routing, Eloquent ORM, Blade templating, validation, auth scaffolding) |
| PostgreSQL | primary database |
| Laravel Breeze/session auth + RoleMiddleware | authentication + role gating *(confirm exact package with Person 1)* |
| Laravel Storage (local disk) | document & impact assessment file storage, served via controllers |
| Blade + shared CSS | server-rendered UI (no SPA framework) |
| Git / GitHub | version control — branches: `main`, `development`, `backend-feature-modules` |
| XAMPP (Apache) / `php artisan serve` | local development environment |

## 3. User roles & access

| Role | Can do |
|---|---|
| **Extension Coordinator (EC)** | everything: trainings CRUD, participants, review attendance, all documents, evaluation builder + responses, impact assessment review, reports, contact inbox, account management |
| **Project Leader** (old "Trainer") | own trainings: participants, attendance marking, documents (public/restricted/own), evaluation builder + responses for own trainings |
| **Beneficiary** | own profile, browse trainings, answer evaluation forms for enrolled trainings, view public documents, notifications |
| **Evaluator** | submit impact assessments (Draft → Submitted) for completed trainings, view own submissions + EC feedback |
| **Public (guest)** | landing page, public training announcements, completed-trainings showcase, contact form, login/register |

## 4. Module flows (summary)

- **Trainings** (Person 1): EC creates → assigns PL → status Proposed → Approved → Ongoing → Completed; optional `is_public` flag publishes it to the public site.
- **Participants**: EC/PL enrolls (auto ID `BF-YYYY-####`); optional link to a beneficiary portal account; enable/disable access. *(detail: doc 02)*
- **Attendance**: PL adds session days (seeds Absent for all), marks Present/Absent/Late; one record per participant per day; EC reviews summaries. *(doc 03)*
- **Documents**: upload (pdf/doc/docx/jpg/jpeg/png ≤10 MB) with visibility public/restricted/private; served through permission-checked routes. *(doc 04)*
- **Evaluations**: EC/PL builds per-training question form (rating/text/yesno/multiple choice) → sends (notifies) → beneficiaries answer once → responses + averages viewable. *(doc 05)*
- **Impact Assessment**: evaluator submits report (+file) for completed training, Draft→Submitted→Reviewed by EC with notes; both sides notified. *(doc 07)*
- **Notifications**: DB rows per event (6 event types), bell dropdown with unread badge, mark-read/mark-all. *(doc 08)*
- **Reports**: 8 dashboard count cards + accomplishment/attendance/evaluation/impact tables with defined formulas. *(doc 09)*
- **Public pages**: DB-driven announcements + showcase, contact form → EC inbox with throttle + honeypot. *(doc 10)*

## 5. Database tables & purpose

| Table | Purpose |
|---|---|
| users | all login accounts with role column (EC, project_leader, beneficiary, evaluator) *(confirm final shape with Person 1)* |
| trainings | training programs; status workflow; trainer_id = Project Leader; is_public |
| participants | people enrolled in a training; optional beneficiary_id → portal account |
| attendance | one row per participant/training/session_date; status + time in/out |
| documents | uploaded file metadata + visibility; file on Storage disk |
| evaluation_forms | per-training question set (JSON) + sent_at |
| evaluation_responses | one JSON answer set per beneficiary per form (unique) |
| impact_assessments | evaluator reports: status Draft/Submitted/Reviewed, EC notes, optional file |
| notifications | per-user event messages, is_read |
| contact_messages | public contact form inbox |
| migrations/sessions/etc. | Laravel framework tables |

## 6. Testing results *(fill after Week 3 pass)*

| Area | Result | Notes |
|---|---|---|
| Authentication & roles | ☐ Pass ☐ Fail | |
| Trainings CRUD | ☐ Pass ☐ Fail | |
| Participants | ☐ Pass ☐ Fail | |
| Attendance | ☐ Pass ☐ Fail | |
| Documents | ☐ Pass ☐ Fail | |
| Evaluations | ☐ Pass ☐ Fail | |
| Impact assessment | ☐ Pass ☐ Fail | |
| Notifications | ☐ Pass ☐ Fail | |
| Reports/dashboard | ☐ Pass ☐ Fail | |
| Public pages + contact | ☐ Pass ☐ Fail | |

## 7. Completed features vs. future improvements *(fill at cleanup — mirror 13-final-issue-list.md)*

**Completed:**
-

**For future improvement (documented, not built this cycle):**
- Skills Utilization module (forms/aggregates existed in old prototype — carried as future work unless scoped in)
- Learning Modules & internal Messages pages from old prototype
- Email delivery for notifications (currently in-app only)
- Participant-survey strand of impact assessment (see doc 07 scope flag)

## 8. Known issues *(fill from 13-final-issue-list.md at cleanup)*

| # | Issue | Severity | Workaround |
|---|---|---|---|
| | | | |

## 9. README skeleton (paste-ready)

```markdown
# PAThrive
Extension Training Management & Skills Utilization Tracking System — CIT, SLSU.

## Stack
Laravel (PHP 8.x) · PostgreSQL · Blade

## Setup
1. git clone <repo> && cd <repo>
2. composer install && cp .env.example .env && php artisan key:generate
3. Configure PostgreSQL creds in .env, then: php artisan migrate --seed
4. php artisan serve

## Roles
Extension Coordinator · Project Leader · Beneficiary · Evaluator (+ public pages)

## Team
Person 1 — foundation (auth, roles, migrations, trainings) · Person 2 — feature modules, testing, docs
```
