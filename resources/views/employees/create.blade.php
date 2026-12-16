@extends('layouts.app')

@section('title', 'Add employee')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add</li>
@endsection

@section('content')
    @include('employees._form', ['action' => route('employees.store'), 'method' => 'POST'])
@endsection
