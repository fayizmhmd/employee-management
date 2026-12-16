@extends('layouts.app')

@section('title', 'Employees')

@section('actions')
    <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i><span class="d-none d-sm-inline"> Add employee</span></a>
@endsection

@section('content')
@php($filtered = $search !== '' || $departmentId)

<div class="card">
    <div class="card-header py-3">
        <form method="GET" action="{{ route('employees.index') }}" class="row g-2 align-items-center" role="search">
            <div class="col-12 col-md-5">
                <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search name, email or phone" aria-label="Search employees">
            </div>
            <div class="col-8 col-md-3">
                <select name="department" class="form-select" aria-label="Filter by department" data-autosubmit>
                    <option value="">All departments</option>
                    @foreach ($departments as $id => $name)
                        <option value="{{ $id }}" @selected($departmentId == $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-auto d-flex align-items-center gap-2">
                <button type="submit" class="btn btn-outline-secondary">Search</button>
                @if ($filtered)
                    <a href="{{ route('employees.index') }}" class="small">Clear</a>
                @endif
            </div>
            <div class="col-12 col-md text-md-end small text-secondary">
                @if ($filtered)
                    {{ number_format($employees->total()) }} of {{ number_format($totalEmployees) }} {{ \Illuminate\Support\Str::plural('employee', $totalEmployees) }}
                @else
                    {{ number_format($totalEmployees) }} {{ \Illuminate\Support\Str::plural('employee', $totalEmployees) }}
                @endif
            </div>
        </form>
    </div>

    @if ($employees->isEmpty())
        <div class="empty-state">
            @if ($filtered)
                <p class="mb-2">No employees match your search.</p>
                <a href="{{ route('employees.index') }}" class="small">Clear filters</a>
            @else
                <p class="mb-2">No employees yet.</p>
                <a href="{{ route('employees.create') }}" class="small">Add employee</a>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-stack">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Age</th>
                        <th scope="col">Date of birth</th>
                        <th scope="col">Department</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employees as $employee)
                        <tr>
                            <td data-label="Name"><a href="{{ route('employees.show', $employee) }}" class="text-body">{{ $employee->full_name }}</a></td>
                            <td data-label="Phone" class="text-nowrap">{{ $employee->phone }}</td>
                            <td data-label="Age">{{ $employee->age }}</td>
                            <td data-label="Date of birth" class="text-nowrap">{{ $employee->date_of_birth->format('d M Y') }}</td>
                            <td data-label="Department">{{ $employee->department->name }}</td>
                            <td class="table-actions">
                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-link" aria-label="View {{ $employee->full_name }}">View</a>
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-link" aria-label="Edit {{ $employee->full_name }}">Edit</a>
                                <button type="button" class="btn btn-sm btn-link text-danger" aria-label="Delete {{ $employee->full_name }}"
                                        data-delete-url="{{ route('employees.destroy', $employee) }}"
                                        data-delete-name="{{ $employee->full_name }}"
                                        data-delete-message="Their record and profile photo will be permanently removed.">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="card-footer bg-white py-2">{{ $employees->links() }}</div>
        @endif
    @endif
</div>
@endsection
