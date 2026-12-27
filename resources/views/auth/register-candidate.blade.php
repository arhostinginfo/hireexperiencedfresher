@extends('layouts.public')

@section('title', 'Register as Candidate')
@section('meta_description', 'Create your free candidate account on ExperiencedFreshers.com and apply for manufacturing jobs.')

@section('content')
<div class="auth-wrap">
    @include('auth._side', ['heading' => 'Get hired by <span class="text-accent">manufacturing companies</span>', 'text' => 'Register with your name, mobile number and email ID. Then complete your biodata to apply.',
        'points' => ['Fresher and experienced jobs', 'Auto-generated professional biodata', 'Save companies and jobs']])
    <div class="auth-form">
        <div class="inner">
            <h1 class="h3 mb-1">Register as Candidate</h1>
            <p class="text-muted mb-4">Already registered? <a href="{{ route('candidate.login') }}">Candidate Login</a></p>
            <form method="POST" action="{{ route('candidate.register') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Full name</label>
                    <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autocomplete="name">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="mobile">Mobile number</label>
                    <div class="input-group">
                        <span class="input-group-text rounded-0">+91</span>
                        <input id="mobile" name="mobile" value="{{ old('mobile') }}" inputmode="numeric" maxlength="10" class="form-control @error('mobile') is-invalid @enderror" required autocomplete="tel-national">
                        @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email ID</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">At least 8 characters with letters and numbers.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Confirm password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password">
                    </div>
                </div>
                <button class="btn btn-primary w-100">Create Account</button>
                <p class="small text-muted mt-3 mb-0">We'll send a verification link to your email address.</p>
            </form>
        </div>
    </div>
</div>
@endsection
