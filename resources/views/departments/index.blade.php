@extends('layouts.app')

@section('title', 'Departments')

@section('actions')
    <a href="{{ route('departments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i><span class="d-none d-sm-inline"> Add department</span></a>
@endsection

@section('content')
<div class="card">
    <div class="card-header py-3">
        <form method="GET" action="{{ route('departments.index') }}" class="row g-2 align-items-center" role="search">
            <div class="col-12 col-md-5">
                <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search departments" aria-label="Search departments">
            </div>
            <div class="col-auto d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
                @if ($search !== '')
                    <a href="{{ route('departments.index') }}" class="small">Clear</a>
                @endif
            </div>
            <div class="col-12 col-md text-md-end small text-secondary">
                {{ number_format($totalDepartments) }} {{ \Illuminate\Support\Str::plural('department', $totalDepartments) }}
            </div>
        </form>
    </div>

    @if ($departments->isEmpty())
        <div class="empty-state">
            @if ($search !== '')
                <p class="mb-2">No departments match “{{ $search }}”.</p>
                <a href="{{ route('departments.index') }}" class="small">Clear search</a>
            @else
                <p class="mb-2">No departments yet.</p>
                <a href="{{ route('departments.create') }}" class="small">Add department</a>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-stack">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Employees</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departments as $department)
                        <tr>
                            <td data-label="Name"><a href="{{ route('departments.show', $department) }}" class="text-body">{{ $department->name }}</a></td>
                            <td data-label="Description" class="text-secondary" style="max-width: 320px">{{ \Illuminate\Support\Str::limit($department->description, 80) ?: '—' }}</td>
                            <td data-label="Employees"><a href="{{ route('employees.index', ['department' => $department->id]) }}" class="text-body">{{ $department->employees_count }}</a></td>
                            <td class="table-actions">
                                <a href="{{ route('departments.show', $department) }}" class="btn btn-sm btn-link" aria-label="View {{ $department->name }}">View</a>
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-link" aria-label="Edit {{ $department->name }}">Edit</a>
                                @include('departments._delete-button', ['compact' => true])
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($departments->hasPages())
            <div class="card-footer bg-white py-2">{{ $departments->links() }}</div>
        @endif
    @endif
</div>
@endsection
