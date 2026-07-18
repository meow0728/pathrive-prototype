# Participant Management Module — Preparation

**Status:** Draft for Person 1 integration. Nothing here is wired into routes or migrations.
**Old source pages:** `ec/participants.php`, `trainer/participants.php`

## Module flow

1. EC (or Project Leader for own trainings) opens participant list → search by name/ID, filter by training.
2. EC adds a participant → system auto-generates `id_number` (`BF-YYYY-0001` style, matching old `generateNextId()` in `includes/db.php`) → participant saved, optionally assigned to a training.
3. EC edits / disables (soft toggle `is_active`) / deletes a participant.
4. Participant row can later link to a self-registered beneficiary account (`beneficiary_id`).
5. Show page displays profile + enrolled training + attendance summary + evaluation status.

## Fields

| Field | Type | Required | Notes |
|---|---|---|---|
| training_id | FK trainings, nullable | no | "Assigned Training" dropdown |
| beneficiary_id | FK beneficiaries/users, nullable | no | linked portal account; not editable in form |
| full_name | string(160) | **yes** | |
| id_number | string(40), unique | auto | generated `BF-YYYY-####` on create; editable on edit |
| phone | string(30) | no | PH format `09XX XXX XXXX`, 11 digits |
| address | string(255) | no | |
| age | integer 1–120 | no | |
| sex | enum Male/Female/Other | no | |
| barangay | string(120) | no | |
| municipality | string(120) | no | |
| beneficiary_type | enum | **yes** (default Other) | Out-of-School Youth, Displaced Worker, Solo Parent, Farmer, Retiree, Other |

## Validation rules (Laravel)

```php
// store
[
    'full_name'        => ['required','string','max:160'],
    'training_id'      => ['nullable','integer','exists:trainings,id'],
    'phone'            => ['nullable','string','max:30','regex:/^09\d{2}\s?\d{3}\s?\d{4}$/'],
    'address'          => ['nullable','string','max:255'],
    'age'              => ['nullable','integer','min:1','max:120'],
    'sex'              => ['nullable','in:Male,Female,Other'],
    'barangay'         => ['nullable','string','max:120'],
    'municipality'     => ['nullable','string','max:120'],
    'beneficiary_type' => ['required','in:Out-of-School Youth,Displaced Worker,Solo Parent,Farmer,Retiree,Other'],
]
// update: same + 'id_number' => ['nullable','string','max:40', Rule::unique('participants')->ignore($participant)]
```

## Controller functions (see `controller-drafts/ParticipantController.php`)

| Method | Route (proposed) | Purpose |
|---|---|---|
| index | GET `/participants` | list + `?q=` search + `?training=` filter |
| create | GET `/participants/create` | add form |
| store | POST `/participants` | validate, generate BF id, save |
| show | GET `/participants/{participant}` | details + attendance/eval summary |
| edit | GET `/participants/{participant}/edit` | edit form |
| update | PUT `/participants/{participant}` | validate, save |
| destroy | DELETE `/participants/{participant}` | confirm + delete |
| toggle | PATCH `/participants/{participant}/toggle` | enable/disable `is_active` |

Access: EC = all; Project Leader = participants of own trainings only (enforced with `whereHas('training', fn($q) => $q->where('trainer_id', auth()->id()))` — final gate is Person 1's RoleMiddleware).

## Blade drafts

`blade-drafts/participants/` → `index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`. All extend a placeholder `layouts.app`.

## Test scenarios (for Week 2)

- [ ] Add with only full_name + beneficiary_type → saves, BF id generated, unique
- [ ] Add with all fields → all values persisted correctly in PostgreSQL
- [ ] Blank full_name → validation error shown, old input kept
- [ ] Age 0 / 121 / non-numeric → rejected
- [ ] Phone `0912 345 6789` accepted; `1234` rejected
- [ ] Search by partial name and by BF id
- [ ] Filter by training shows only that training's participants
- [ ] Edit changes persist; id_number uniqueness enforced
- [ ] Disable participant → badge/flag flips; enable restores
- [ ] Delete participant → row gone; attendance rows cascade (confirm FK behavior with Person 1)
- [ ] Project Leader cannot see/edit participants of other trainers' trainings
