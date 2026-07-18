# Full System Testing Checklist (Week 3)

End-to-end acceptance pass over the whole system, run **after** all modules are integrated. Per-module deep scenarios live in docs 02–05, 07–10; this list is the final sweep. Log failures in `13-final-issue-list.md`.

**Tester:** ________  **Date:** ________  **Build/commit:** ________

## 1. Authentication (Person 1's modules — verify, don't fix)

- [ ] Login works for each role: EC / Project Leader / Beneficiary / Evaluator
- [ ] Wrong password → error, no session created
- [ ] Logout clears session; Back button doesn't reopen a dashboard
- [ ] Registration flows create accounts with the right role
- [ ] Password recovery (if in scope) delivers and resets
- [ ] Session expiry redirects to login without a crash

## 2. Role restriction matrix

Try each row's URL logged in as each column. ✔ = allowed, ✖ = must be blocked (403/redirect).

| URL area | EC | PL | Beneficiary | Evaluator | Guest |
|---|---|---|---|---|---|
| EC dashboard/reports | ✔ | ✖ | ✖ | ✖ | ✖ |
| Trainings CRUD | ✔ | own only | ✖ | ✖ | ✖ |
| Participants | ✔ | own trainings | ✖ | ✖ | ✖ |
| Attendance marking | review | own trainings | ✖ | ✖ | ✖ |
| Documents (restricted) | ✔ | ✔ | ✖ | ✖ | ✖ |
| Evaluation builder | ✔ | ✔ | ✖ | ✖ | ✖ |
| Evaluation answering | ✖ | ✖ | own trainings | ✖ | ✖ |
| Impact assessment submit | ✖ | ✖ | ✖ | ✔ | ✖ |
| Impact assessment review | ✔ | ✖ | ✖ | own only | ✖ |
| Public pages | ✔ | ✔ | ✔ | ✔ | ✔ |

- [ ] Every ✖ cell verified blocked (test by pasting URLs directly)
- [ ] ID tampering: changing `/participants/5` → `/participants/6` etc. never shows another owner's data

## 3. Core flows (happy path, in order)

- [ ] EC creates training → assigns PL → status Approved
- [ ] EC/PL adds participants (manual + linked beneficiary account)
- [ ] PL adds attendance day → marks Present/Late/Absent → saves → summary % correct
- [ ] EC/PL uploads document per visibility level → correct roles see each
- [ ] EC builds evaluation form → sends → beneficiary notified → answers → EC sees response + averages
- [ ] Training marked Completed → evaluator submits impact assessment → EC notified → reviews → evaluator notified
- [ ] Dashboard cards reflect all of the above; numbers match PostgreSQL counts
- [ ] Guest browses public trainings → sends contact message → EC notified and reads it

## 4. Error handling & edge cases

- [ ] Every form: submit empty → validation errors, old input kept, no 500s
- [ ] Duplicate protections: same attendance day, second evaluation response, duplicate id_number
- [ ] Deletes cascade cleanly (participant → attendance; training → forms) — no orphan crashes
- [ ] Large text / special characters (`' " < > &`, emoji) save and render escaped everywhere
- [ ] File uploads: wrong type, oversized, renamed extension all rejected gracefully
- [ ] Nonexistent IDs in URLs → 404 page, not a stack trace
- [ ] `APP_DEBUG=false` verified for any demo/defense build

## 5. Data verification (PostgreSQL)

- [ ] Row counts for each table match what the UI reports
- [ ] Timestamps stored in the right timezone (check `APP_TIMEZONE` — PH = Asia/Manila)
- [ ] JSON columns (questions/answers) round-trip intact
- [ ] Unique indexes exist: attendance (training, participant, date); evaluation_responses (form, beneficiary)

## 6. Evidence for documentation

- [ ] Screenshot each role's dashboard + one happy-path flow per module → `screenshots/` (organized per module)
- [ ] Copy final checklist results into `12-system-documentation.md` §Testing Results
- [ ] Log every failure in `13-final-issue-list.md` with reproduce steps
