{{-- DRAFT (Person 2). Shared fields for create/edit. Expects $participant (nullable) and $trainings. --}}
<div class="form-group">
    <label class="form-label">Full Name *</label>
    <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
           value="{{ old('full_name', $participant->full_name ?? '') }}" placeholder="Juan Dela Cruz" required>
    @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

@isset($participant)
    <div class="form-group">
        <label class="form-label">ID Number</label>
        <input type="text" name="id_number" class="form-control @error('id_number') is-invalid @enderror"
               value="{{ old('id_number', $participant->id_number) }}">
        @error('id_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
@endisset

<div class="form-row">
    <div class="form-group">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $participant->phone ?? '') }}" placeholder="0912 345 6789" maxlength="13">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <label class="form-label">Age</label>
        <input type="number" name="age" class="form-control @error('age') is-invalid @enderror"
               value="{{ old('age', $participant->age ?? '') }}" min="1" max="120">
        @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <label class="form-label">Sex</label>
        <select name="sex" class="form-control @error('sex') is-invalid @enderror">
            <option value="">— Select —</option>
            @foreach (['Male', 'Female', 'Other'] as $sex)
                <option value="{{ $sex }}" @selected(old('sex', $participant->sex ?? '') === $sex)>{{ $sex }}</option>
            @endforeach
        </select>
        @error('sex') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label class="form-label">Barangay</label>
        <input type="text" name="barangay" class="form-control @error('barangay') is-invalid @enderror"
               value="{{ old('barangay', $participant->barangay ?? '') }}">
        @error('barangay') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <label class="form-label">Municipality</label>
        <input type="text" name="municipality" class="form-control @error('municipality') is-invalid @enderror"
               value="{{ old('municipality', $participant->municipality ?? '') }}">
        @error('municipality') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-group">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
           value="{{ old('address', $participant->address ?? '') }}" placeholder="Brgy., Municipality, Province">
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label class="form-label">Beneficiary Type *</label>
        <select name="beneficiary_type" class="form-control @error('beneficiary_type') is-invalid @enderror" required>
            @foreach (['Out-of-School Youth', 'Displaced Worker', 'Solo Parent', 'Farmer', 'Retiree', 'Other'] as $type)
                <option value="{{ $type }}" @selected(old('beneficiary_type', $participant->beneficiary_type ?? 'Other') === $type)>
                    {{ $type }}
                </option>
            @endforeach
        </select>
        @error('beneficiary_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group">
        <label class="form-label">Assigned Training</label>
        <select name="training_id" class="form-control @error('training_id') is-invalid @enderror">
            <option value="">— Select Training —</option>
            @foreach ($trainings as $training)
                <option value="{{ $training->id }}" @selected(old('training_id', $participant->training_id ?? '') == $training->id)>
                    {{ $training->title }}
                </option>
            @endforeach
        </select>
        @error('training_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
