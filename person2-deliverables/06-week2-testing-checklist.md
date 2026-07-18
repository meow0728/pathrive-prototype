# Week 2 Integration Testing Checklist

Use this once Person 1 has the Laravel foundation (auth, roles, migrations) running and the module drafts are integrated. Per-module scenarios live in each module doc (§Test scenarios); this is the run order + cross-cutting checks + error log.

## Test accounts needed (ask Person 1)

- [ ] Extension Coordinator account
- [ ] Project Leader account (with at least 1 assigned training)
- [ ] Second Project Leader account (for wrong-owner tests)
- [ ] Beneficiary account (linked to a participant of a training)
- [ ] Evaluator account

## Run order

1. [ ] Seed sample data (`sample-data/SampleDataSeeder.php` + `participants.csv`)
2. [ ] **Participants** — scenarios in `02-participant-module.md`
3. [ ] **Attendance** — scenarios in `03-attendance-module.md` (needs participants)
4. [ ] **Documents** — scenarios in `04-document-upload-module.md`
5. [ ] **Evaluations** — scenarios in `05-evaluation-forms-module.md` (needs participants + beneficiary account)
6. [ ] Verify DB rows in PostgreSQL after each module (`psql` or pgAdmin): counts match UI

## Cross-cutting checks (every module)

- [ ] Validation errors re-display the form with old input kept (`old()`)
- [ ] Flash success message after each create/update/delete
- [ ] CSRF: forms fail without token (Laravel default) — no 419s in normal flows
- [ ] Wrong-role access: beneficiary hitting EC routes → blocked by RoleMiddleware
- [ ] Wrong-owner access: PL #2 opening PL #1's training data → 403/redirect
- [ ] Direct object references: incrementing ids in URLs doesn't leak other users' data
- [ ] Pagination + search work together (query string preserved)
- [ ] Dates/times display in local format and store correctly in PostgreSQL

## PostgreSQL-specific things to watch (old code was MySQL)

- [ ] Case-insensitive search: old `LIKE` → use `ilike` (already in controller drafts)
- [ ] `ON DUPLICATE KEY UPDATE` → `updateOrCreate` / `upsert` (already in drafts)
- [ ] Enum columns: Person 1 may use check constraints or string columns — validation rules are the guard either way
- [ ] Boolean columns: old tinyint 0/1 → real booleans

## Error log

| # | Date | Module | Steps to reproduce | Expected | Actual | Screenshot | Status |
|---|------|--------|--------------------|----------|--------|------------|--------|
| 1 | | | | | | | Open |
| 2 | | | | | | | Open |

## Need from Person 1 before testing can start

- [ ] Migrations run for: participants, attendance, documents, evaluation_forms, evaluation_responses (+ notifications table if ready)
- [ ] Route names confirmed (drafts assume `participants.*`, `attendance.*`, `documents.*`, `evaluations.*`)
- [ ] Layout name confirmed (drafts assume `layouts.app`)
- [ ] Role helper API confirmed (drafts assume `isExtensionCoordinator()` / `isProjectLeader()`)
- [ ] Decisions from `01-old-prototype-review.md` §7 (file size limit, allowed types, visibility naming, question types)
