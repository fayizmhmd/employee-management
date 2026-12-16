@extends('layouts.app')

@section('title', $employee->full_name)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
    <li class="breadcrumb-item active" aria-current="page">Details</li>
@endsection

@section('actions')
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i><span class="d-none d-sm-inline"> Edit</span></a>
    <button type="button" class="btn btn-outline-danger"
            data-delete-url="{{ route('employees.destroy', $employee) }}"
            data-delete-name="{{ $employee->full_name }}"
            data-delete-message="Their record and profile photo will be permanently removed.">
        <i class="bi bi-trash3 me-1"></i><span class="d-none d-sm-inline"> Delete</span>
    </button>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div class="mb-3">@include('partials.avatar', ['employee' => $employee, 'size' => 'avatar-lg'])</div>
                <h2 class="h5 mb-1">{{ $employee->full_name }}</h2>
                <a href="{{ route('departments.show', $employee->department) }}" class="badge rounded-pill text-bg-light border fw-medium text-decoration-none">{{ $employee->department->name }}</a>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="mailto:{{ $employee->email }}" class="btn btn-sm btn-light"><i class="bi bi-envelope me-1"></i> Email</a>
                    <a href="tel:{{ $employee->phone }}" class="btn btn-sm btn-light"><i class="bi bi-telephone me-1"></i> Call</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header py-3"><h2 class="h6 mb-0">Employee information</h2></div>
            <div class="card-body">
                <dl class="row detail-list mb-0">
                    <div class="col-sm-6"><dt>Full name</dt><dd>{{ $employee->full_name }}</dd></div>
                    <div class="col-sm-6"><dt>Email address</dt><dd class="text-break">{{ $employee->email }}</dd></div>
                    <div class="col-sm-6"><dt>Phone number</dt><dd>{{ $employee->phone }}</dd></div>
                    <div class="col-sm-6"><dt>Gender</dt><dd>{{ $employee->gender_label }}</dd></div>
                    <div class="col-sm-6"><dt>Date of birth</dt><dd>{{ $employee->date_of_birth->format('d F Y') }}</dd></div>
                    <div class="col-sm-6"><dt>Age</dt><dd>{{ $employee->age }} years</dd></div>
                    <div class="col-sm-6"><dt>Department</dt><dd>{{ $employee->department->name }}</dd></div>
                    <div class="col-sm-6"><dt>Added</dt><dd>{{ $employee->created_at->format('d M Y, H:i') }}</dd></div>
                    <div class="col-12"><dt>Address</dt><dd class="mb-0" style="white-space: pre-line">{{ $employee->address }}</dd></div>
                </dl>
            </div>
            <div class="card-footer bg-white small text-secondary py-3">
                Last updated {{ $employee->updated_at->diffForHumans() }}
            </div>
        </div>
    </div>
</div>
@endsection
