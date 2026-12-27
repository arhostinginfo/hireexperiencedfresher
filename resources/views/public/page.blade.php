@extends('layouts.public')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
        </ol></nav>
        <h1>{{ $page->title }}</h1>
        @if($page->meta_description)<p class="mb-0" style="max-width:640px">{{ $page->meta_description }}</p>@endif
    </div>
</section>
<section class="pb-5 bg-light-ef">
    <div class="container">
        <div class="row g-4 pull-up">
            <div class="col-lg-8">
                {{-- Content is managed by administrators only --}}
                <div class="detail-card prose">{!! $page->content !!}</div>
            </div>
            <div class="col-lg-4">
                <div class="d-grid gap-3">
                    <a href="{{ route('candidate.register') }}" class="detail-card d-flex gap-3 align-items-center text-decoration-none">
                        <span class="icon-tile"><i class="bi bi-person-plus"></i></span>
                        <span><span class="d-block fw-bold" style="color:#111827">Register as Candidate</span><span class="small text-muted">Build your biodata &amp; apply</span></span>
                        <i class="bi bi-chevron-right ms-auto text-muted"></i>
                    </a>
                    <a href="{{ route('company.register') }}" class="detail-card d-flex gap-3 align-items-center text-decoration-none">
                        <span class="icon-tile orange"><i class="bi bi-building-add"></i></span>
                        <span><span class="d-block fw-bold" style="color:#111827">Register as Company</span><span class="small text-muted">Post requirements &amp; hire</span></span>
                        <i class="bi bi-chevron-right ms-auto text-muted"></i>
                    </a>
                    <a href="{{ route('jobs.index') }}" class="detail-card d-flex gap-3 align-items-center text-decoration-none">
                        <span class="icon-tile green"><i class="bi bi-search"></i></span>
                        <span><span class="d-block fw-bold" style="color:#111827">Find Jobs</span><span class="small text-muted">Browse manufacturing openings</span></span>
                        <i class="bi bi-chevron-right ms-auto text-muted"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
