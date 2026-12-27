@extends('layouts.portal')

@section('title', 'Company Profile')

@section('subtitle')Approval status:
    <span class="{{ ['approved' => 'badge-soft-green', 'pending' => 'badge-soft-yellow', 'rejected' => 'badge-soft-red'][$company->status] }}">{{ ucfirst($company->status) }}</span>@endsection
@section('actions')@if($company->isApproved())<a href="{{ route('companies.show', $company) }}" target="_blank" class="btn btn-outline-primary"><i class="bi bi-box-arrow-up-right me-1"></i>View public profile</a>@endif @endsection

@section('content')
<form method="POST" action="{{ route('company.profile.update') }}" enctype="multipart/form-data" class="card" novalidate>
    <div class="card-body p-4">
        @csrf @method('PUT')
        @include('company._fields', ['registering' => false])
        <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="small text-muted"><span class="text-danger fw-bold">*</span> Required fields</span>
            <button class="btn btn-primary px-5">Save profile</button>
        </div>
    </div>
</form>
@endsection
