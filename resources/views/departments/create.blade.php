@extends('layouts.app')

@section('title', 'Add department')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">Departments</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add</li>
@endsection

@section('content')
    @include('departments._form', ['action' => route('departments.store'), 'method' => 'POST'])
@endsection
