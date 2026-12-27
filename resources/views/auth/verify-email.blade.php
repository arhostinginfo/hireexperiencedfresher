@extends('layouts.public')

@section('title', 'Verify your email')

@section('content')
<section class="py-5 bg-light-ef">
    <div class="container" style="max-width:600px">
        <div class="detail-card p-5 text-center">
            <i class="bi bi-envelope-check text-primary" style="font-size:3rem"></i>
            <h1 class="h3 mt-3">Verify your email address</h1>
            <p class="text-muted">We have sent a verification link to <strong>{{ auth()->user()->email }}</strong>. Click the link in the email to activate your account.</p>
            <form method="POST" action="{{ route('verification.send') }}" class="d-inline">@csrf
                <button class="btn btn-primary">Resend verification email</button>
            </form>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf
                <button class="btn btn-link">Logout</button>
            </form>
        </div>
    </div>
</section>
@endsection
