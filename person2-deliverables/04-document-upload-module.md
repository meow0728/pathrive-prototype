# Document Upload Module — Preparation

**Status:** Draft for Person 1 integration.
**Old source pages:** `ec/documents.php`, `trainer/documents.php`

## Flow

1. EC or Project Leader uploads a file (drag & drop zone kept from old prototype), optionally linked to a training, with a visibility level.
2. File stored via Laravel Storage (`storage/app/documents`, served through a controller — **not** a public flat `uploads/` folder like the old prototype).
3. List page: search, type icon, training, visibility (inline change, uploader only or EC), uploader, date.
4. Download/view routes check visibility before serving.
5. Delete removes DB row + stored file.

## Fields

| Field | Type | Notes |
|---|---|---|
| training_id | FK, nullable | "General" when null |
| uploaded_by | FK users | auto = `auth()->id()` |
| file_name | string | stored name (hashed, e.g. `doc_ab12….pdf`) |
| original_name | string | shown to users, used as download name |
| file_type | string(10) | extension lowercase |
| file_size | integer | bytes |
| file_path | string | Storage-relative path |
| visibility | enum | `public` / `restricted` / `private` |

**Visibility rules** (spec naming; old `ec_trainer` → `restricted`):
- `public` — all logged-in roles incl. beneficiaries (+ selected files on public pages if EC marks them so — confirm)
- `restricted` — EC + Project Leaders only
- `private` — uploader + EC only

## Validation rules (Laravel)

```php
[
    'file'        => ['required','file','mimes:pdf,doc,docx,jpg,jpeg,png','max:10240'], // 10 MB in KB — confirm limit
    'training_id' => ['nullable','integer','exists:trainings,id'],
    'visibility'  => ['required','in:public,restricted,private'],
]
```

Spec's allowed types: PDF, DOC, DOCX, JPG, JPEG, PNG. (Old prototype also allowed xlsx/mp4 at 20 MB — flagged in `01-old-prototype-review.md` §7 for Person 1's decision. Also check `upload_max_filesize`/`post_max_size` in php.ini match the chosen limit.)

## Controller functions (see `controller-drafts/DocumentController.php`)

| Method | Route (proposed) | Purpose |
|---|---|---|
| index | GET `/documents` | list + search, filtered by role visibility |
| store | POST `/documents` | validate, store file, save row |
| download | GET `/documents/{document}/download` | visibility check → streamed download |
| view | GET `/documents/{document}` | inline view (images/PDF) |
| setVisibility | PATCH `/documents/{document}/visibility` | uploader or EC |
| destroy | DELETE `/documents/{document}` | uploader or EC; deletes file + row |

## Test scenarios (for Week 2)

- [ ] Upload PDF / DOCX / JPG / PNG → saved, appears in list, opens correctly
- [ ] Upload .exe / .zip / renamed .exe→.pdf → rejected (mimes rule checks content, not just extension)
- [ ] Upload > limit → clear validation error (not a blank PHP post_max_size failure)
- [ ] Upload with no file → validation error
- [ ] Linked training shows title; unlinked shows "General"
- [ ] Private doc invisible to Project Leader and beneficiary; visible to uploader + EC
- [ ] Restricted doc invisible to beneficiary; visible to EC + Project Leaders
- [ ] Public doc visible to all logged-in roles
- [ ] Direct URL guessing (`/storage/...`) does NOT serve files — only controller routes do
- [ ] Download preserves original filename
- [ ] Delete removes both DB row and physical file
- [ ] Visibility change by non-owner non-EC → 403
