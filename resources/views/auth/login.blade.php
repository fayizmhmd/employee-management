@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
<div class="card login-card">
    <div class="card-body p-4">
        <h1 class="h4 text-center mb-1">Employee Management</h1>
        <p class="text-secondary text-center mb-4">Sign in to continue</p>

        @include('partials.alerts')

        <form method="POST" action="{{ route('login.store') }}" novalidate data-once>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required autofocus autocomplete="username">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="current-password">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Sign in</button>
        </form>
    </div>
</div>
@endsection
