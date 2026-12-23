@extends('layouts.app')

@section('title', 'Sign In | ScanServe')

@section('card-title', 'Sign In to Your Dashboard')
@section('card-subtitle', 'Set up your company workspace and start managing your canteen operations effortlessly.')

@section('form-content')
    <!-- Session Status Alert -->
    @if (session('status'))
        <div class="alert alert-success py-2 small" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="#">
        @csrf

        <!-- Company / Canteen Name -->
        <div class="mb-3">
            <label for="company_name" class="form-label">Company Name</label>
            <div class="input-icon-group">
                <i class="bi bi-building leading-icon"></i>
                <input
                    type="text"
                    id="company_name"
                    name="company_name"
                    value="{{ old('company_name') }}"
                    class="form-control @error('company_name') is-invalid @enderror"
                    placeholder="Savanna Catering"
                    required
                    autofocus
                >
            </div>
            @error('company_name')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Admin Full Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Admin Full Name</label>
            <div class="input-icon-group">
                <i class="bi bi-person leading-icon"></i>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Thabo Molefe"
                    required
                    autocomplete="name"
                >
            </div>
            @error('name')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Work Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Work Email Address</label>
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
                    autocomplete="email"
                >
            </div>
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Phone Number -->
        <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <div class="input-icon-group">
                <i class="bi bi-telephone leading-icon"></i>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    class="form-control @error('phone') is-invalid @enderror"
                    placeholder="+267 71 234 567"
                    required
                >
            </div>
            @error('phone')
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
                    autocomplete="new-password"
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

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-icon-group">
                <i class="bi bi-shield-lock leading-icon"></i>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control pe-5"
                    placeholder="••••••••••••••"
                    required
                    autocomplete="new-password"
                >
                <button type="button" class="password-toggle" data-target="password_confirmation" aria-label="Show password">
                    <i class="bi bi-eye"></i>
                    <span>Show</span>
                </button>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-ss-navy w-100">
            Create Account
        </button>
    </form>

    <!-- Divider -->
    <div class="divider-or">
        <span>or</span>
    </div>

    <!-- Back to Login Secondary Button -->
    <a href="{{ route('index') }}" class="btn btn-ss-outline-green w-100">
        Sign In to Existing Account
    </a>

 @endsection