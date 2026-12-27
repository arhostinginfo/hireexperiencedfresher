@extends('layouts.public')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@php
    $email = \App\Models\Setting::get('contact_email');
    $phone = \App\Models\Setting::get('contact_phone');
    $address = \App\Models\Setting::get('contact_address');
@endphp

@section('content')
<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
        </ol></nav>
        <h1>{{ $page->title }}</h1>
        <p class="mb-0" style="max-width:640px">{{ $page->meta_description }}</p>
    </div>
</section>
<section class="pb-5 bg-light-ef">
    <div class="container">
        <div class="row g-4 pull-up">
            <div class="col-md-4">
                <a href="mailto:{{ $email }}" class="detail-card d-block h-100 text-decoration-none">
                    <span class="icon-tile mb-3"><i class="bi bi-envelope"></i></span>
                    <div class="lbl small text-muted fw-semibold">Email us</div>
                    <div class="fw-bold text-break" style="color:#111827">{{ $email }}</div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="detail-card d-block h-100 text-decoration-none">
                    <span class="icon-tile green mb-3"><i class="bi bi-telephone"></i></span>
                    <div class="small text-muted fw-semibold">Call us</div>
                    <div class="fw-bold" style="color:#111827">{{ $phone }}</div>
                </a>
            </div>
            <div class="col-md-4">
                <div class="detail-card h-100">
                    <span class="icon-tile orange mb-3"><i class="bi bi-geo-alt"></i></span>
                    <div class="small text-muted fw-semibold">Office</div>
                    <div class="fw-bold" style="color:#111827">{{ $address }}</div>
                </div>
            </div>
            @if(trim(strip_tags($page->content)))
                <div class="col-12"><div class="detail-card prose">{!! $page->content !!}</div></div>
            @endif
        </div>
    </div>
</section>
@endsection
