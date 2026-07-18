# Reports & Dashboard Module — Preparation

**Status:** Draft for Person 1 integration (Week 2 prep).
**Old source pages:** `ec/dashboard.php`, `ec/reports.php`, `trainer/activity.php`

## Dashboard cards (spec list) — backend count for each

| Card | Query (Eloquent draft) |
|---|---|
| Total trainings | `Training::count()` |
| Total participants | `Participant::count()` |
| Ongoing trainings | `Training::where('status','Ongoing')->count()` |
| Completed trainings | `Training::where('status','Completed')->count()` |
| Total beneficiaries | `User::beneficiaries()->count()` (adjust to Person 1's role scope) |
| Total documents | `Document::count()` |
| Pending evaluations | sent forms' linked beneficiaries minus their responses (see formula 3) |
| Submitted impact assessments | `ImpactAssessment::where('status','Submitted')->count()` |

Design note (from dataviz guidance): these are **stat tiles, not charts** — label + number, values in normal text color, no per-card decorative hues. Status-like coloring only where it means something (e.g., nothing on "Total trainings"; a status badge inside tables is fine).

## Report formulas

1. **Attendance % (per participant)** = (Present + Late) ÷ total session days of their training × 100
2. **Attendance % (per training)** = (Present + Late records) ÷ (participants × session days) × 100
3. **Pending evaluations** = Σ over sent evaluation forms of (beneficiaries linked to the training − responses received)
4. **Evaluation response rate (per form)** = responses ÷ beneficiaries linked × 100
5. **Impact assessment counts** = group by status (Draft excluded from EC-facing counts)
6. **Training accomplishment** = enrolled ÷ target_participants × 100

## Report tables (old reports page — keep these)

- **Training Accomplishments**: title, area, Project Leader, schedule, status, enrolled/target, accomplishment %
- **Beneficiary Report**: name, email, address, trainings enrolled (count + list), registered date
- **Attendance Summary**: per training — sessions held, avg attendance % (links to the module's summary page)
- **Evaluation Summary**: per form — training, sent date, responses/linked beneficiaries, rating averages
- **Impact Assessment Status**: per training — evaluator, title, status, submitted/reviewed dates

If charts are added later (old page had trainings-by-area / by-status queries "for chart"): follow the dataviz method — pick form first, fixed categorical hue order, one axis, run the palette validator. Tables above already provide the required table view.

## Controller functions (see `controller-drafts/ReportController.php`)

| Method | Route (proposed) | Purpose |
|---|---|---|
| dashboard | GET `/dashboard` | the 8 cards + recent trainings table |
| index | GET `/reports` | all report tables |
| *(later)* export | GET `/reports/export` | CSV/print — old prototype had per-page print stylesheets; reuse pattern |

Role scoping: EC sees all; Project Leader dashboard scopes every count with `->where('trainer_id', auth()->id())` / `whereHas('training', ...)`.

## Test scenarios (Week 3 — "check dashboard numbers match database records")

For each card, compare against direct SQL in PostgreSQL (`psql -c "SELECT COUNT(*) FROM trainings"` etc.):

- [ ] Total trainings, ongoing, completed match `trainings` rows by status
- [ ] Total participants matches `participants` count
- [ ] Total beneficiaries matches beneficiary-role users
- [ ] Total documents matches `documents` count
- [ ] Pending evaluations: create form → send → have 1 of 3 linked beneficiaries respond → card shows 2
- [ ] Submitted impact assessments increments on submit, decrements on review
- [ ] Attendance % formula: 2 present + 1 late + 1 absent over 4 sessions = 75%
- [ ] Accomplishment %: 5 enrolled / 20 target = 25%
- [ ] Project Leader dashboard shows only own-training numbers
- [ ] All counts at zero-data state render 0, not errors
