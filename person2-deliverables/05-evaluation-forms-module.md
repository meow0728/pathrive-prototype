# Evaluation Forms Module — Preparation

**Status:** Draft for Person 1 integration.
**Old source pages:** `ec/evaluations.php` (builder + responses), `beneficiary/evaluations.php` (answering), `trainer/evaluations.php`

## Flow (matches deliverables spec)

1. EC **or Project Leader** creates an evaluation form for a training (old prototype: one form per training — keep unless Person 1 wants many).
2. Creator adds questions (repeatable rows in the builder).
3. "Send" stamps `sent_at` and creates notifications for the Project Leader + all beneficiaries linked to the training (this is the Week 2 notification hook).
4. Beneficiary opens the form, answers, submits once — **unique (form_id, beneficiary_id)**.
5. EC / Project Leader views responses per beneficiary + a summary (counts, rating averages).

## Data model (from old prototype — flexible JSON, recommend keeping)

- **evaluation_forms**: training_id, title, `questions` JSON, created_by, sent_at
- **evaluation_responses**: form_id, training_id, beneficiary_id, `answers` JSON, submitted_at + unique (form_id, beneficiary_id)

Question JSON shape:

```json
{
  "label": "Overall Rating",
  "type": "rating",            // rating | text | yesno | multiple_choice
  "required": true,
  "options": ["Option A", "Option B"]   // multiple_choice only
}
```

Question types (spec) → input rendered:
| Type | Input | Answer stored |
|---|---|---|
| rating | 1–5 stars/radios | int 1–5 |
| text | textarea | string |
| yesno | Yes / No radios | "Yes"/"No" |
| multiple_choice | radios from options | chosen option string |

(Old prototype had text/textarea/radio/select/rating; mapping decision recorded in `01-old-prototype-review.md` §7.)

## Validation rules (Laravel)

```php
// save form (builder)
[
    'training_id'           => ['required','integer','exists:trainings,id'],
    'title'                 => ['required','string','max:200'],
    'questions'             => ['required','array','min:1'],
    'questions.*.label'     => ['required','string','max:255'],
    'questions.*.type'      => ['required','in:rating,text,yesno,multiple_choice'],
    'questions.*.required'  => ['sometimes','boolean'],
    'questions.*.options'   => ['required_if:questions.*.type,multiple_choice','array','min:2'],
    'questions.*.options.*' => ['string','max:255'],
]

// submit answers — per-question rules are built dynamically from the stored
// question list (see EvaluationController::answerRules()): required flag,
// integer 1..5 for rating, in:Yes,No for yesno, in:<options> for multiple_choice.
```

Controller-level checks: beneficiary must be a participant of the form's training; form must be `sent`; re-submission blocked (unique index is the backstop).

## Controller functions (see `controller-drafts/EvaluationController.php`)

| Method | Route (proposed) | Who | Purpose |
|---|---|---|---|
| index | GET `/evaluations` | EC/PL | trainings list with form status, response counts |
| builder | GET `/evaluations/{training}/builder` | EC/PL | create/edit form questions |
| saveForm | POST `/evaluations/{training}` | EC/PL | validate + save questions JSON |
| send | POST `/evaluations/{training}/send` | EC/PL | stamp sent_at + notify |
| responses | GET `/evaluations/{training}/responses` | EC/PL | per-beneficiary answers + summary |
| answerForm | GET `/my-evaluations/{form}` | Beneficiary | render questions |
| submit | POST `/my-evaluations/{form}` | Beneficiary | validate dynamic rules, save once |

## Blade drafts

`blade-drafts/evaluations/` → `builder.blade.php` (repeatable question rows, JS add/remove), `answer.blade.php` (beneficiary side), `responses.blade.php` (per-response cards + rating averages).

## Sample questions (also in sample-data)

1. Overall Rating — rating, required
2. Was the training relevant to your livelihood? — yesno, required
3. Which topic was most useful? — multiple_choice: [Hands-on activity, Lecture, Group work, Materials]
4. What did you learn from this training? — text
5. Suggestions for improvement — text, optional

## Test scenarios (for Week 2)

- [ ] Create form with 1 question of each type → saves; reload builder shows same questions
- [ ] Empty title / zero questions / multiple_choice with <2 options → validation errors
- [ ] Send → sent_at stamped; notifications created for PL + linked beneficiaries
- [ ] Beneficiary sees form only after it is sent, and only for their training
- [ ] Required question left blank → error; optional blank → accepted
- [ ] Rating outside 1–5 or tampered multiple_choice value → rejected
- [ ] Second submission by same beneficiary → blocked (friendly message)
- [ ] Responses page shows every answer under the right question label
- [ ] Rating average matches manual computation
- [ ] Editing questions after responses exist → decide policy with Person 1 (lock vs. version) — flag
