@extends('layouts.portal')

@section('title', 'Edit Job Posting')

@section('content')
<p class="text-muted">Company: <strong>{{ $job->company->company_name }}</strong></p>
<form method="POST" action="{{ route('admin.jobs.update', $job) }}" class="card" novalidate>
    <div class="card-body p-4">
        @csrf @method('PUT')
        @include('jobs._form-fields')
        <button class="btn btn-primary mt-4 px-5">Save</button>
        <a href="{{ route('admin.jobs.index') }}" class="btn btn-link mt-4">Cancel</a>
    </div>
</form>
@endsection
