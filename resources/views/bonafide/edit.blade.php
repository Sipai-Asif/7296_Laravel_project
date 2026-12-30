@extends('layouts.app')

@section('title', 'Edit Bonafide Certificate')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Bonafide Certificate</h5>
                <span class="badge text-bg-primary">{{ $certificate->certificate_no }}</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('bonafide.update', $certificate) }}" novalidate>
                    @csrf
                    @method('PUT')
                    @include('bonafide._form')
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="small text-muted mb-2"><i class="bi bi-eye"></i> Live preview (updates as you type)</div>
        <div class="shadow-sm border">
            @include('bonafide._certificate', [
                'name'       => old('student_name', $certificate->student_name),
                'enrollment' => old('enrollment_no', $certificate->enrollment_no),
                'course'     => old('course', $certificate->course ?: 'B.Tech. (Computer Engineering)'),
                'session'    => old('academic_year', $certificate->academic_year ?: \App\Models\BonafideCertificate::defaultSession()),
                'date'       => now()->format('d-m-Y'),
            ])
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-target]').forEach(function (input) {
        const target = document.getElementById(input.dataset.target);
        const sync = () => { target.textContent = input.value; };
        input.addEventListener('input', sync);
        sync();
    });
</script>
@endpush
