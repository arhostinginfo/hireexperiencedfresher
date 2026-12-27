@extends('layouts.public')

@section('title', $title)

@section('content')
<div class="auth-wrap">
    @include('auth._side', match($role) {
        'company' => ['heading' => 'Hire the right people <span class="text-accent">for your plant</span>', 'text' => 'Manage your company profile, employee requirements and shortlisted candidates.',
                      'points' => ['Post multiple employee requirements', 'Search candidates by skills & experience', 'Download candidate biodata in PDF']],
        'admin' => ['heading' => 'Portal <span class="text-accent">administration</span>', 'text' => 'Manage candidates, companies, job postings, masters and website content.', 'points' => ['Approve company profiles', 'Monitor applications', 'Manage content & banners']],
        default => ['heading' => 'Your next manufacturing job <span class="text-accent">starts here</span>', 'text' => 'Build your biodata, apply for jobs and track your applications.',
                    'points' => ['Automatic professional biodata', 'Download biodata as PDF', 'Track application status']],
    })
    <div class="auth-form">
        <div class="inner">
            <h1 class="h3 mb-1">{{ $title }}</h1>
            <p class="text-muted mb-4">Log in with your email address and password.</p>

            @if(session('success'))<div class="alert alert-success rounded-0">{{ session('success') }}</div>@endif

            <form method="POST" action="{{ url($role . '/login') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="email">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>

            @if($role !== 'admin')
                <p class="mt-4 text-center small">
                    Don't have an account?
                    <a href="{{ route($role . '.register') }}" class="fw-semibold">Register as {{ $role === 'company' ? 'Company' : 'Candidate' }}</a>
                </p>
                <p class="text-center small text-muted">
                    @if($role === 'company') Looking for a job? <a href="{{ route('candidate.login') }}">Candidate Login</a>
                    @else Hiring? <a href="{{ route('company.login') }}">Company Login</a> @endif
                </p>
            @endif
        </div>
    </div>
</div>
@endsection
