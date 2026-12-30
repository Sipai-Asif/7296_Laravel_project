@extends('layouts.app')

@section('title', 'Bonafide - ' . $certificate->student_name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <a href="{{ route('bonafide.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to list
    </a>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-success btn-sm"><i class="bi bi-printer"></i> Print / Save as PDF</button>
        <a href="{{ route('bonafide.edit', $certificate) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal">
            <i class="bi bi-trash"></i> Delete
        </button>
    </div>
</div>

<div class="bcert-wrap mx-auto shadow-sm border" style="max-width:1100px">
    @include('bonafide._certificate', [
        'name'       => $certificate->student_name,
        'enrollment' => $certificate->enrollment_no,
        'course'     => $certificate->course,
        'session'    => $certificate->academic_year,
        'date'       => $certificate->issue_date->format('d-m-Y'),
    ])
</div>

<div class="modal fade no-print" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('bonafide.destroy', $certificate) }}" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Delete the bonafide of <strong>{{ $certificate->student_name }}</strong>
                ({{ $certificate->enrollment_no }})? This cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection
