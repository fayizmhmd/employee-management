@extends('layouts.app')

@section('title', 'Edit employee')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
    <li class="breadcrumb-item"><a href="{{ route('employees.show', $employee) }}">{{ $employee->full_name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
    @include('employees._form', ['action' => route('employees.update', $employee), 'method' => 'PUT'])
@endsection
