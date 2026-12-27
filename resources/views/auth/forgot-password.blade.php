@extends('layouts.public')

@section('title', 'Forgot password')

@section('content')
<section class="py-5 bg-light-ef">
    <div class="container" style="max-width:520px">
        <div class="detail-card p-4 p-md-5">
            <h1 class="h3">Forgot password?</h1>
            <p class="text-muted">Enter your registered email address and we'll send you a link to reset your password.</p>
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary w-100">Send reset link</button>
            </form>
        </div>
    </div>
</section>
@endsection
