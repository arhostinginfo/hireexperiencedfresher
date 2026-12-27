@extends('layouts.public')

@section('title', 'Register as Company')
@section('meta_description', 'Register your manufacturing company on ExperiencedFreshers.com, post employee requirements and hire freshers and experienced professionals.')

@section('content')
<section class="page-hero">
    <div class="container" style="max-width:960px">
        <span class="eyebrow mb-2" style="color:#ff9a4d">For employers</span>
        <h1>Register as Company</h1>
        <p class="mb-0">Exclusively for manufacturing companies. Your profile goes live after admin approval. Already registered? <a href="{{ route('company.login') }}" class="text-white fw-semibold text-decoration-underline">Company Login</a></p>
    </div>
</section>
<section class="pb-5 bg-light-ef">
    <div class="container" style="max-width:960px">
        <div class="row g-3 pull-up mb-4">
            @foreach([['bi-building-add', '', 'Register', 'Fill company & HR details'], ['bi-patch-check', 'green', 'Get approved', 'Profile verified by admin'], ['bi-briefcase', 'orange', 'Start hiring', 'Post requirements & shortlist']] as $n => [$icon, $tone, $t, $d])
                <div class="col-md-4"><div class="detail-card d-flex gap-3 align-items-center py-3"><span class="icon-tile {{ $tone }}"><i class="bi {{ $icon }}"></i></span><div><div class="fw-bold" style="color:#111827">{{ $n + 1 }}. {{ $t }}</div><div class="small text-muted">{{ $d }}</div></div></div></div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('company.register') }}" enctype="multipart/form-data" class="detail-card p-4 p-md-5" novalidate>
            @csrf
            @if($errors->any())<div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill me-1"></i> Please correct the highlighted fields.</div>@endif
            @include('company._fields', ['company' => null, 'registering' => true])

            <h2 class="h5 mt-4 mb-3 border-bottom pb-2">Login Password</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">At least 8 characters with letters and numbers. You will log in with the email ID above.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password_confirmation">Confirm password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                <button class="btn btn-primary btn-lg px-5">Register company</button>
                <span class="small text-muted">We'll email you a verification link.</span>
            </div>
        </form>
    </div>
</section>
@endsection
