@extends('layouts.app')

@section('title', 'Edit department')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">Departments</a></li>
    <li class="breadcrumb-item"><a href="{{ route('departments.show', $department) }}">{{ $department->name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
    @include('departments._form', ['action' => route('departments.update', $department), 'method' => 'PUT'])
@endsection
