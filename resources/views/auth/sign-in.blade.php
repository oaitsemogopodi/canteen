@extends('layouts.app')

@section('title', 'Sign In | ScanServe')

@section('card-title', 'Sign In to Your Dashboard')

@section('form-content')
    <!-- Session Status Alert -->
    @if (session('status'))
        <div class="alert alert-success py-2 small" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="#">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-icon-group">
                <i class="bi bi-envelope leading-icon"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="admin@company.co.bw"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-icon-group">
                <i class="bi bi-lock leading-icon"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control pe-5 @error('password') is-invalid @enderror"
                    placeholder="••••••••••••••"
                    required
                    autocomplete="current-password"
                >
                <button type="button" class="password-toggle" data-target="password" aria-label="Show password">
                    <i class="bi bi-eye"></i>
                    <span>Show</span>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember_me">
                    Remember me
                </label>
            </div>
            @if (Route::has('password.request'))
                <a href="" class="forgot-link">Forgot password?</a>
            @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-ss-navy w-100">
            Sign In
        </button>
    </form>

    <!-- Divider -->
    <div class="divider-or">
        <span>or</span>
    </div>

    <!-- Register Secondary Button -->
    <a href="{{ route('sign-up') }}" class="btn btn-ss-outline-green w-100">
        Dont't have an account? Register Now
    </a>
@endsection
