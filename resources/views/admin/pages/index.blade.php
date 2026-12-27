@extends('layouts.portal')

@section('title', 'Website Content')
@section('subtitle', 'Edit the About Us, Contact Us and other website pages.')

@section('content')
<div class="card">
    <ul class="list-group list-group-flush">
        @foreach($pages as $p)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div><span class="fw-semibold">{{ $p->title }}</span> <span class="small text-muted">/{{ $p->slug }} · updated {{ $p->updated_at->diffForHumans() }}</span></div>
                <a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            </li>
        @endforeach
    </ul>
</div>
<p class="small text-muted mt-3">Home page text and contact details are under <a href="{{ route('admin.settings') }}">Site Settings</a>; home page banners under <a href="{{ route('admin.banners.index') }}">Banners</a>.</p>
@endsection
