# Impact Assessment Module — Preparation

**Status:** Draft for Person 1 integration (Week 2 prep).
**Old source pages:** `evaluator/impact_assessment.php`, `ec/impact_assessment.php`, `beneficiary/impact_assessment.php`

## Scope note (flag for Person 1)

The old prototype has **two strands** under "Impact Assessment":
1. **Evaluator submissions** — evaluator uploads an assessment document for a completed training; EC reviews it. *This is what the deliverables spec describes — drafts below cover this.*
2. **Participant surveys** — EC builds a survey form sent to beneficiaries (identical pattern to Evaluation Forms: fields JSON + responses JSON + unique (form_id, beneficiary_id)). If this stays in scope, reuse the Evaluation Forms module drafts nearly verbatim (tables `impact_assessment_forms` / `impact_assessment_responses` in the old code) — confirm with Person 1.

## Flow (spec)

1. Evaluator logs in → views completed trainings available for assessment.
2. Evaluator submits an impact assessment: title, description, optional file, linked training. Can save as **Draft** first (new in spec — old system submitted directly).
3. On submit, status → **Submitted**, `submitted_at` stamped, EC notified (notification hook).
4. EC opens review page → filters by status, reads submission, downloads file, writes review notes.
5. EC marks **Reviewed** → `reviewed_at` + `ec_notes` saved, evaluator notified.

Statuses: `Draft` → `Submitted` → `Reviewed`.

## Fields (old table `impact_assessments` — created ad-hoc in old code, missing from DBML)

| Field | Type | Required | Notes |
|---|---|---|---|
| evaluator_id | FK users | auto | `auth()->id()` |
| training_id | FK trainings, nullable | no | dropdown limited to **Completed** trainings |
| title | string(200) | **yes** | |
| description | text | no | |
| file_name / original_name / file_type / file_size / file_path | file metadata | no | optional attachment, same storage pattern as Documents module |
| status | enum | auto | Draft / Submitted / Reviewed |
| submitted_at | datetime, nullable | auto | set when leaving Draft |
| ec_notes | text, nullable | no | written by EC at review |
| reviewed_at | datetime, nullable | auto | set on review |

## Validation rules (Laravel)

```php
// evaluator submit / save draft
[
    'title'       => ['required','string','max:200'],
    'description' => ['nullable','string','max:5000'],
    'training_id' => ['nullable','integer',
                      Rule::exists('trainings','id')->where('status','Completed')],
    'file'        => ['nullable','file','mimes:pdf,doc,docx,jpg,jpeg,png','max:10240'], // old limit was 10 MB
]

// EC review
[
    'ec_notes' => ['nullable','string','max:5000'],
]
```

Controller-level checks: evaluator can only edit/delete **own** assessments and only while `Draft`; EC can review only `Submitted` ones; file deleted from storage when the record is deleted.

## Controller functions (see `controller-drafts/ImpactAssessmentController.php`)

| Method | Route (proposed) | Who | Purpose |
|---|---|---|---|
| index | GET `/impact-assessments` | Evaluator | own submissions + search |
| store | POST `/impact-assessments` | Evaluator | create as Draft or Submitted (`action` field) |
| submit | PATCH `/impact-assessments/{ia}/submit` | Evaluator | Draft → Submitted + notify EC |
| destroy | DELETE `/impact-assessments/{ia}` | Evaluator (own, Draft) / EC | delete + remove file |
| download | GET `/impact-assessments/{ia}/file` | owner / EC | stream attachment |
| review | GET `/impact-assessments/review` | EC | all submissions, filter by status/search |
| markReviewed | PATCH `/impact-assessments/{ia}/review` | EC | save ec_notes, status → Reviewed + notify evaluator |

## Test scenarios (Week 3 support)

- [ ] Save as Draft → status Draft, no submitted_at, EC does **not** see it in review queue (confirm: or sees it grayed — ask Person 1)
- [ ] Submit draft → status Submitted, submitted_at set, EC notified
- [ ] Direct submit (skip draft) → same result
- [ ] Missing title → validation error
- [ ] File: PDF/DOC/DOCX/JPG/PNG ≤10 MB accepted; other types / oversized rejected
- [ ] Training dropdown only lists **Completed** trainings
- [ ] Evaluator A cannot see/edit/delete Evaluator B's assessments
- [ ] Evaluator cannot edit after Submitted
- [ ] EC review saves notes + reviewed_at, status → Reviewed, evaluator notified
- [ ] Reviewed assessment cannot be re-reviewed (or re-review updates notes — decide with Person 1)
- [ ] Delete removes the stored file from disk
