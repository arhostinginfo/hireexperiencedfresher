@extends('layouts.portal')

@section('title', $job->exists ? 'Edit Requirement' : 'Post Requirement')
@section('subtitle', 'Describe the position so the right candidates can find and apply for it.')

@section('content')
<form method="POST" action="{{ $job->exists ? route('company.jobs.update', $job) : route('company.jobs.store') }}" class="card" novalidate>
    <div class="card-body p-4">
        @csrf
        @if($job->exists) @method('PUT') @endif
        @include('jobs._form-fields')
        <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="small text-muted"><span class="text-danger fw-bold">*</span> Required fields</span>
            <div class="d-flex gap-2">
                <a href="{{ route('company.jobs.index') }}" class="btn btn-light">Cancel</a>
                <button class="btn btn-primary px-4">{{ $job->exists ? 'Update requirement' : 'Post requirement' }}</button>
            </div>
        </div>
    </div>
</form>
@endsection
