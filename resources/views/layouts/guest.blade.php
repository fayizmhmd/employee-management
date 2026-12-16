@extends('layouts.base')

@section('body-class', 'guest-body')

@section('body')
<main class="guest-wrapper">
    @yield('content')
</main>
@endsection
