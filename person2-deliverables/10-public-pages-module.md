# Public Pages — Backend Preparation

**Status:** Draft for Person 1 integration (Week 3 prep).
**Old source pages:** `eclandingpage.php`, `trainings-public.php`, `contact.php`, `about.php`, `privacy.php`, `terms.php`

## Key finding from the old prototype

`trainings-public.php` shows **hardcoded** sample programs, not database rows. The new version must pull real trainings from the DB, filtered to what is safe to publish (see data matrix below).

## Pages & routes (proposed, all guest-accessible)

| Route | Page | Content |
|---|---|---|
| GET `/` | Landing | hero, about CIT extension, stats strip (public counts), featured trainings, CTA to register/login |
| GET `/trainings` | Public training announcements | Approved/Ongoing = "announcements", selected Completed = showcase; category filter pills; stats row |
| GET `/contact` | Contact | office info cards + message form |
| POST `/contact` | — | validate, save `contact_messages`, notify ECs |
| `/about`, `/privacy`, `/terms` | Static | port old content as Blade views |
| `/login`, `/register` | Auth | **Person 1's scope** — links only |

## What is public vs. private

| Public (guest can see) | Private (login + role required) |
|---|---|
| Training title, category/area, description, schedule, venue, status | Dashboards and all counts beyond the public stats strip |
| Target/enrolled **count** (aggregate only) | Participant names and records |
| Project Leader name (confirm with Person 1 — old public page showed trainer names) | Attendance records |
| Selected Completed trainings (EC-chosen showcase) | Documents with `restricted`/`private` visibility |
| Public-visibility documents **if** EC marks them for the public site (confirm) | Evaluation forms & responses |
| Landing page stats: total trainings, total beneficiaries served (rounded) | Impact assessment records |
| Contact info | Notifications, contact message inbox |

**Publishing control:** add `is_public` boolean to trainings (default false) so EC explicitly chooses what appears on the public site — safer than auto-publishing every row. Flag for Person 1's migration.

## Contact form

Fields (from old prototype): `name`, `email`, `subject`, `message` → table `contact_messages` (+ `is_read`, timestamps). On save: notify all active ECs (old behavior — keep; EC inbox = old `ec/messages.php`).

```php
// validation
[
    'name'    => ['required','string','max:120'],
    'email'   => ['required','email','max:120'],
    'subject' => ['required','string','max:200'],
    'message' => ['required','string','max:5000'],
    'website' => ['prohibited'], // honeypot — hidden field real users never fill
]
```

Anti-spam (public form, no login): honeypot field above + Laravel rate limiter (`throttle:5,1` on the POST route). Both are in the controller draft.

## Controller functions (see `controller-drafts/PublicPageController.php`)

| Method | Purpose |
|---|---|
| home | landing: public stats + up to 6 featured public trainings |
| trainings | announcements (Approved/Ongoing, public) + completed showcase, category filter |
| contact | show info + form |
| sendMessage | validate → save → notify ECs → flash success |

## Test checklist (contact + public pages)

- [ ] All public routes load **logged out** (no auth redirect)
- [ ] Public trainings list shows only `is_public` rows; Proposed/private rows never appear
- [ ] No participant names, documents, or evaluation data reachable from any public page
- [ ] Contact: valid submission saves row + notifies every active EC + shows success
- [ ] Missing field / bad email → inline errors, inputs kept
- [ ] Honeypot filled → rejected silently; 6th submission in a minute → 429 throttled
- [ ] `<script>` in message renders escaped in EC inbox (XSS check)
- [ ] Logged-out access to `/dashboard`, `/participants`, etc. redirects to login (per matrix above)
- [ ] Category filter shows correct subsets; empty category shows empty state
