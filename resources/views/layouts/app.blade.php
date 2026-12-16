@extends('layouts.base')

@section('body-class', 'app-body')

@section('body')
<div class="app-shell">
    {{-- Sidebar: fixed on lg+, offcanvas on smaller screens --}}
    <aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
        <div class="offcanvas-header">
            <span class="offcanvas-title brand" id="sidebarLabel">{{ config('app.name') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-0">
            <a href="{{ route('employees.index') }}" class="brand d-none d-lg-block">{{ config('app.name') }}</a>

            <nav class="nav flex-column app-nav">
                <a class="nav-link @if(request()->routeIs('employees.*')) active @endif" href="{{ route('employees.index') }}">Employees</a>
                <a class="nav-link @if(request()->routeIs('departments.*')) active @endif" href="{{ route('departments.index') }}">Departments</a>
            </nav>

            <div class="mt-auto sidebar-user">
                <div class="small text-secondary text-truncate mb-2">{{ auth()->user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Log out</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Open navigation">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="min-w-0">
                @hasSection('breadcrumbs')
                    <nav aria-label="breadcrumb"><ol class="breadcrumb small mb-0">@yield('breadcrumbs')</ol></nav>
                @endif
                <h1 class="h4 mb-0 text-truncate">@yield('title')</h1>
            </div>
            <div class="ms-auto d-flex gap-2 flex-shrink-0">@yield('actions')</div>
        </header>

        <main class="app-content">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</div>

@include('partials.delete-modal')
@endsection
