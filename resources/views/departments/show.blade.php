@extends('layouts.app')

@section('title', $department->name)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">Departments</a></li>
    <li class="breadcrumb-item active" aria-current="page">Details</li>
@endsection

@section('actions')
    <a href="{{ route('departments.edit', $department) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i><span class="d-none d-sm-inline"> Edit</span></a>
    <div class="d-flex align-items-center">@include('departments._delete-button', ['compact' => false])</div>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header py-3"><h2 class="h6 mb-0">Department information</h2></div>
            <div class="card-body">
                <dl class="detail-list mb-0">
                    <dt>Department ID</dt><dd>#{{ $department->id }}</dd>
                    <dt>Name</dt><dd>{{ $department->name }}</dd>
                    <dt>Description</dt><dd style="white-space: pre-line">{{ $department->description ?: '—' }}</dd>
                    <dt>Employees</dt><dd>{{ $department->employees_count }}</dd>
                    <dt>Created at</dt><dd>{{ $department->created_at->format('d M Y, H:i') }}</dd>
                    <dt>Updated at</dt><dd class="mb-0">{{ $department->updated_at->format('d M Y, H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center py-3">
                <h2 class="h6 mb-0">Employees in this department</h2>
                <a href="{{ route('employees.create') }}" class="btn btn-sm btn-outline-primary ms-auto"><i class="bi bi-person-plus me-1"></i> Add</a>
            </div>
            @if ($employees->isEmpty())
                <div class="empty-state">
                    
                    <h3 class="h6">No employees in this department</h3>
                    <p class="text-secondary small mb-0">Employees assigned to {{ $department->name }} will appear here.</p>
                </div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach ($employees as $employee)
                        <li class="list-group-item d-flex align-items-center gap-3 py-3 position-relative">
                            @include('partials.avatar', ['employee' => $employee])
                            <div class="min-w-0">
                                <a href="{{ route('employees.show', $employee) }}" class="fw-semibold text-body text-decoration-none stretched-link">{{ $employee->full_name }}</a>
                                <div class="small text-secondary text-truncate">{{ $employee->email }} · {{ $employee->phone }}</div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                @if ($employees->hasPages())
                    <div class="card-footer bg-white py-3">{{ $employees->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
