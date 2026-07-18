# Notifications Module — Preparation

**Status:** Draft for Person 1 integration (Week 2 prep).
**Old source:** `notifications` table + bell dropdown in each role's `layout.php`; `*/notifications.php` were just mark-all-read redirects.

## How the old prototype did it (worth keeping)

- Topbar **bell icon** with unread-count badge (shows `9+` above nine)
- Dropdown lists the 8 latest unread notifications (message + relative date + link)
- "Mark all read" link
- Rows created inline by other modules (evaluation send, impact assessment submit, etc.) — no queues/mail; simple DB rows. Keep that simplicity.

## Notification events (spec) — where each is fired from

| Event | Fired in | Recipient | Message draft |
|---|---|---|---|
| Project Leader assigned to training | Training store/update (Person 1) | the PL | "You have been assigned as Project Leader for: {training}" |
| Beneficiary added to training | ParticipantController@store (when beneficiary_id set) | the beneficiary | "You have been enrolled in training: {training}" |
| Evaluation form available | EvaluationController@send *(already drafted)* | PL + linked beneficiaries | "An evaluation form is available for training: {training}" |
| Impact assessment submitted | ImpactAssessmentController@store/submit *(already drafted)* | all ECs | "New impact assessment submitted: {title}" |
| Document uploaded | DocumentController@store (add) | EC (when PL uploads) / PL (when EC uploads to their training) | "New document uploaded for training: {training}" |
| Training status updated | Training status change (Person 1) | PL + linked beneficiaries | "Training '{training}' is now {status}" |

Recommendation: one tiny helper (`Notification::notify($userId, $message, $trainingId = null, $link = null)`) or a `NotificationService`, so modules never build rows by hand.

## Fields (old table, simplified)

| Field | Type | Notes |
|---|---|---|
| user_id | FK users | recipient. Old schema also had a `role` broadcast column — with unified Laravel users, per-user rows are simpler; keep `role` only if broadcast-to-role is wanted (flag for Person 1) |
| training_id | FK, nullable | context link |
| message | text | required |
| link | string, nullable | route to open on click |
| is_read | boolean, default false | |
| created_at | timestamp | shown as "Jul 18, 3:02 PM" |

## Controller functions (see `controller-drafts/NotificationController.php`)

| Method | Route (proposed) | Purpose |
|---|---|---|
| index | GET `/notifications` | full list page (read + unread, paginated) |
| markRead | PATCH `/notifications/{notification}/read` | single mark-read, then redirect to `link` |
| markAllRead | POST `/notifications/read-all` | bell dropdown "Mark all read" |

Plus a **view composer** (or layout partial data) supplying `$unreadCount` + latest 8 unread to the topbar bell on every page — draft in `blade-drafts/notifications/dropdown.blade.php`.

## Validation

No user-submitted content — rows are system-generated. Only guard: users may only read/mark **their own** notifications (`where('user_id', auth()->id())` on every query).

## Test scenarios (Week 3 support)

- [ ] Each event in the table above creates a row for the right recipient(s) — trigger each once
- [ ] Bell badge count equals unread rows for the logged-in user
- [ ] Badge shows 9+ when unread > 9
- [ ] Clicking a notification marks it read and opens its link
- [ ] Mark all read zeroes the badge; rows remain on the index page as read
- [ ] User A never sees user B's notifications (change ids in URL)
- [ ] Notification for a deleted training doesn't break the page (nullable FK / `?->`)
