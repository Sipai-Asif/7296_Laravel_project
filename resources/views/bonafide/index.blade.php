@extends('layouts.app')

@section('title', 'All Bonafide Certificates')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Bonafide Certificates</h4>
    <form method="GET" action="{{ route('bonafide.index') }}" class="d-flex gap-2">
        <input type="text" name="search" value="{{ $search }}" class="form-control"
               placeholder="Search name / enrollment / cert no">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        @if ($search !== '')
            <a href="{{ route('bonafide.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Certificate No</th>
                    <th>Student</th>
                    <th>Enrollment</th>
                    <th>Course</th>
                    <th>Academic Year</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($certificates as $c)
                <tr>
                    <td>{{ $certificates->firstItem() + $loop->index }}</td>
                    <td><span class="badge text-bg-primary">{{ $c->certificate_no }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $c->student_name }}</div>

                    </td>
                    <td>{{ $c->enrollment_no }}</td>
                    <td>{{ $c->course }}</td>
                    <td>{{ $c->academic_year }}</td>
                    <td>{{ $c->issue_date->format('d-m-Y') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('bonafide.show', $c) }}" class="btn btn-sm btn-outline-info" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('bonafide.edit', $c) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                data-bs-toggle="modal" data-bs-target="#deleteModal"
                                data-action="{{ route('bonafide.destroy', $c) }}"
                                data-name="{{ $c->student_name }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        No certificates found.
                        <a href="{{ route('bonafide.create') }}">Create the first one</a>.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $certificates->links() }}</div>

{{-- Delete confirmation modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="deleteForm" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete the certificate of <strong id="deleteName"></strong>?
                This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (e) {
        const btn = e.relatedTarget;
        document.getElementById('deleteForm').action = btn.getAttribute('data-action');
        document.getElementById('deleteName').textContent = btn.getAttribute('data-name');
    });
</script>
@endpush
