@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php($isNew = ! $certificate->exists)

<div class="mb-3">
    <label class="form-label">Student Name <span class="text-danger">*</span></label>
    <input type="text" name="student_name" maxlength="60" data-target="c-name"
           value="{{ old('student_name', $certificate->student_name) }}"
           class="form-control @error('student_name') is-invalid @enderror" placeholder="e.g. Asif Sipai">
    @error('student_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Enrollment No <span class="text-danger">*</span></label>
    <input type="text" name="enrollment_no" maxlength="30" data-target="c-enroll"
           value="{{ old('enrollment_no', $certificate->enrollment_no) }}"
           class="form-control @error('enrollment_no') is-invalid @enderror" placeholder="e.g. MU240123456">
    @error('enrollment_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Course <span class="text-danger">*</span></label>
    <input type="text" name="course" maxlength="45" data-target="c-course"
           value="{{ old('course', $certificate->course ?: 'B.Tech. (Computer Engineering)') }}"
           class="form-control @error('course') is-invalid @enderror">
    @error('course') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Academic Year / Session <span class="text-danger">*</span></label>
    <input type="text" name="academic_year" maxlength="12" data-target="c-session"
           value="{{ old('academic_year', $certificate->academic_year ?: \App\Models\BonafideCertificate::defaultSession()) }}"
           class="form-control @error('academic_year') is-invalid @enderror" placeholder="e.g. 2024–25">
    @error('academic_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="alert alert-info py-2 small">
    <i class="bi bi-calendar-check"></i>
    Date is set automatically to today (<strong>{{ now()->format('d-m-Y') }}</strong>) when the bonafide is generated.
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-file-earmark-check"></i> {{ $isNew ? 'Generate Bonafide' : 'Update Bonafide' }}
    </button>
    <a href="{{ route('bonafide.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
