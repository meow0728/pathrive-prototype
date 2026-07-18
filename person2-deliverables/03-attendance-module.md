# Attendance Management Module — Preparation

**Status:** Draft for Person 1 integration.
**Old source page:** `trainer/attendance.php` (grid UI worth keeping — see §UI)

## Process flow

1. Project Leader opens Attendance, selects one of **their assigned trainings**.
2. "Add Day" creates a session date → system seeds an **Absent** row for every enrolled participant (so the day persists even with zero attendees).
3. Grid shows participants (rows) × session days (columns). Leader sets each cell to Present / Absent / Late (old prototype was a Present checkbox; new spec adds Late + time in/out).
4. Save upserts each record — **one record per participant per training per session date** (unique constraint).
5. Extension Coordinator can open the same grid read-only + summary (present %, per-day counts). CSV export / print retained from old prototype.

## Fields

| Field | Type | Required | Notes |
|---|---|---|---|
| training_id | FK trainings | yes | must belong to the logged-in Project Leader (EC: any) |
| participant_id | FK participants | yes | must be enrolled in that training |
| session_date | date | yes | not before training start; not in the future (confirm rule) |
| status | enum | yes | Present / Absent / Late (default Absent) |
| time_in | time, nullable | no | only meaningful for Present/Late |
| time_out | time, nullable | no | must be ≥ time_in |
| recorded_by | FK users | auto | `auth()->id()` |

**DB constraint (for Person 1's migration):** `unique(['training_id','participant_id','session_date'])`.

## Validation rules (Laravel)

```php
// add a session day
[
    'training_id'  => ['required','integer','exists:trainings,id'],
    'session_date' => ['required','date','before_or_equal:today'],
]

// bulk save (grid submit): records[<participant_id>][status] etc.
[
    'training_id'               => ['required','integer','exists:trainings,id'],
    'session_date'              => ['required','date'],
    'records'                   => ['required','array'],
    'records.*.status'          => ['required','in:Present,Absent,Late'],
    'records.*.time_in'         => ['nullable','date_format:H:i'],
    'records.*.time_out'        => ['nullable','date_format:H:i','after_or_equal:records.*.time_in'],
]
```

Plus controller-level checks (not expressible as plain rules):
- training belongs to `auth()->user()` when role = Project Leader
- every participant key belongs to the training
- duplicate day rejected with a friendly message (the unique index is the hard backstop)

## Controller functions (see `controller-drafts/AttendanceController.php`)

| Method | Route (proposed) | Purpose |
|---|---|---|
| index | GET `/attendance?training={id}` | training selector + grid of days × participants |
| addDay | POST `/attendance/day` | create session date, seed Absent rows |
| save | POST `/attendance` | upsert statuses/times for one day (or whole grid) |
| summary | GET `/attendance/summary?training={id}` | per-participant totals + attendance % (EC review) |

## UI notes (from old prototype — keep these)

- Grid header shows `Day N`, date, and live `present/total` counter per day
- Row: `# | Participant name (+ID number) | one cell per day`
- "Add Day N:" date input defaults to today
- CSV export + print stylesheet (landscape, report header with training title/area/date)
- Empty states: "Select a training", "No participants enrolled", "No days yet — add Day 1"

## Test scenarios (for Week 2)

- [ ] Add Day creates Absent records for **all** enrolled participants
- [ ] Adding the same date twice → blocked with error, no duplicate rows
- [ ] Mark Present / Absent / Late → persists after reload
- [ ] time_out earlier than time_in → validation error
- [ ] Duplicate prevention: direct double-submit does not create a second row (unique index)
- [ ] Project Leader cannot open another leader's training (403 / redirect)
- [ ] EC can view any training's attendance
- [ ] Participant added *after* a day exists → decide: backfill Absent for old days, or show blank (flag for Person 1)
- [ ] Summary math: present+late+absent = total sessions; % matches manual count
- [ ] Deleting a participant removes their attendance rows (FK cascade)
