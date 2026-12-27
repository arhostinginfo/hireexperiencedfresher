@extends('layouts.portal')

@section('title', $company->company_name)

@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card"><div class="card-body p-4">
            <div class="d-flex gap-3 align-items-center mb-4">
                @include('partials.logo', ['company' => $company, 'size' => 'lg'])
                <div>
                    <h2 class="h4 mb-1">{{ $company->company_name }}</h2>
                    <span class="{{ ['approved' => 'badge-soft-green', 'pending' => 'badge-soft-yellow', 'rejected' => 'badge-soft-red'][$company->status] }}">{{ ucfirst($company->status) }}</span>
                    @if($company->rejection_reason)<div class="small text-danger mt-1">Reason: {{ $company->rejection_reason }}</div>@endif
                </div>
            </div>
            <dl class="row">
                <dt class="col-sm-4 text-muted fw-normal">Industry</dt><dd class="col-sm-8">{{ $company->industry?->name }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">Company type</dt><dd class="col-sm-8">{{ $company->company_type }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">Location</dt><dd class="col-sm-8">{{ $company->address }}, {{ $company->city }}, {{ $company->state }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">Website</dt><dd class="col-sm-8">@if($company->websiteUrl())<a href="{{ $company->websiteUrl() }}" target="_blank" rel="noopener nofollow">{{ $company->website }}</a>@else — @endif</dd>
                <dt class="col-sm-4 text-muted fw-normal">Contact person</dt><dd class="col-sm-8">{{ $company->contact_person }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">Contact details</dt><dd class="col-sm-8">{{ $company->contact_mobile }} · {{ $company->contact_email }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">Login email verified</dt><dd class="col-sm-8">{{ $company->user->email_verified_at ? 'Yes' : 'No' }}</dd>
                <dt class="col-sm-4 text-muted fw-normal">Job postings</dt><dd class="col-sm-8"><a href="{{ route('admin.jobs.index', ['q' => $company->company_name]) }}">{{ $company->jobs_count }}</a></dd>
                <dt class="col-sm-4 text-muted fw-normal">Company profile</dt><dd class="col-sm-8">{!! nl2br(e($company->profile)) !!}</dd>
                <dt class="col-sm-4 text-muted fw-normal">Description</dt><dd class="col-sm-8">{!! nl2br(e($company->description ?: '—')) !!}</dd>
            </dl>
        </div></div>
    </div>
    <div class="col-xl-4">
        <div class="card"><div class="card-body">
            <h2 class="h6 mb-3">Actions</h2>
            @if($company->status !== 'approved')
                <form method="POST" action="{{ route('admin.companies.approve', $company) }}" class="mb-3">@csrf @method('PATCH')
                    <button class="btn btn-primary w-100"><i class="bi bi-check2-circle me-1"></i> Approve profile</button></form>
            @endif
            @if($company->status !== 'rejected')
                <form method="POST" action="{{ route('admin.companies.reject', $company) }}" class="mb-3">@csrf @method('PATCH')
                    <label class="form-label small" for="rejection_reason">Rejection reason</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="2" class="form-control mb-2" required></textarea>
                    <button class="btn btn-outline-danger w-100">Reject profile</button></form>
            @endif
            <hr>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-outline-primary btn-sm">Edit company</a>
                @if($company->isApproved())
                    <form method="POST" action="{{ route('admin.companies.feature', $company) }}" class="d-grid">@csrf @method('PATCH')
                        <button class="btn btn-outline-primary btn-sm">{{ $company->is_featured ? 'Remove from featured' : 'Mark as featured' }}</button></form>
                    <a href="{{ route('companies.show', $company) }}" target="_blank" class="btn btn-light btn-sm">View public profile</a>
                @endif
                <form method="POST" action="{{ route('admin.companies.toggle', $company) }}" class="d-grid">@csrf @method('PATCH')
                    <button class="btn btn-light btn-sm">{{ $company->user->is_active ? 'Disable company login' : 'Enable company login' }}</button></form>
                <form method="POST" action="{{ route('admin.companies.destroy', $company) }}" class="d-grid" data-confirm="Permanently delete this company, its jobs and applications?" data-confirm-button="Delete">@csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Delete company</button></form>
            </div>
        </div></div>
    </div>
</div>
@endsection
