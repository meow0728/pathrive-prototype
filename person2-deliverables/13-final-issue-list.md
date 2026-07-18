# Final Issue List & Module Status (Week 3 Cleanup)

Single source of truth at project close. Fill during the full-system test (`11-full-system-testing-checklist.md`); copy the summary into `12-system-documentation.md` §7–8 and share with Person 1.

## Module completion matrix *(mark at final review with Person 1)*

| Module | Drafted (P2) | Integrated (P1) | Tested | Status |
|---|---|---|---|---|
| Auth + roles (P1) | n/a | ☐ | ☐ | |
| Trainings CRUD (P1) | n/a | ☐ | ☐ | |
| Participants | ✔ | ☐ | ☐ | |
| Attendance | ✔ | ☐ | ☐ | |
| Documents | ✔ | ☐ | ☐ | |
| Evaluations | ✔ | ☐ | ☐ | |
| Impact assessment | ✔ | ☐ | ☐ | |
| Notifications | ✔ | ☐ | ☐ | |
| Reports/dashboard | ✔ | ☐ | ☐ | |
| Public pages + contact | ✔ | ☐ | ☐ | |

Status values: **Complete** / **Complete with known issues** / **Deferred to future work**

## Open decisions still waiting on Person 1

1. Document rules: max size (10 vs 20 MB), allowed types (spec vs old list) — `01-old-prototype-review.md` §7
2. Visibility naming `restricted` vs old `ec_trainer` — §7
3. Impact assessment second strand (participant surveys) in or out — `07` scope flag
4. `is_public` flag on trainings for the public site — `10`
5. Notification broadcast-to-role column: keep or drop — `08`
6. Evaluation form edit policy after responses exist — `05`
7. Participant added after attendance days exist: backfill Absent or leave blank — `03`

## Issue log

| # | Date | Module | Severity (Blocker/Major/Minor) | Steps to reproduce | Expected | Actual | Screenshot | Status | Fixed in commit |
|---|---|---|---|---|---|---|---|---|---|
| 1 | | | | | | | | Open | |
| 2 | | | | | | | | Open | |
| 3 | | | | | | | | Open | |

## Cleanup checklist

- [ ] Duplicate/stale notes removed from person2-deliverables (docs are numbered 00–13, one topic each)
- [ ] Screenshots organized under `screenshots/<module>/`
- [ ] Sample data files match final column names (re-check `SampleDataSeeder.php` against real migrations)
- [ ] All checkboxes in docs 11–12 resolved
- [ ] This issue list shared with Person 1; every Blocker/Major either fixed or documented in §Known Issues
- [ ] Final module status agreed and recorded above
