@extends('layouts.portal')

@section('title', 'Saved Jobs & Companies')
@section('subtitle', 'Jobs and companies you have bookmarked for later.')

@section('content')
<h2 class="h5 mb-3">Saved jobs ({{ $jobs->count() }})</h2>
<div class="row g-3 mb-5">
    @forelse($jobs as $job)
        <div class="col-md-6 col-xl-4">
            <div class="position-relative">
                @include('partials.job-card')
                <form method="POST" action="{{ route('candidate.saved.job', $job) }}" class="position-absolute top-0 end-0 m-2" style="z-index:3">@csrf
                    <button class="btn btn-sm btn-light" title="Remove"><i class="bi bi-x-lg"></i></button>
                </form>
            </div>
            @if($job->status !== 'active')<small class="text-danger">This requirement is closed.</small>@endif
        </div>
    @empty
        <p class="text-muted">No saved jobs. Use the <i class="bi bi-bookmark"></i> Save button on a job to shortlist it.</p>
    @endforelse
</div>

<h2 class="h5 mb-3">Saved companies ({{ $companies->count() }})</h2>
<div class="row g-3">
    @forelse($companies as $c)
        <div class="col-md-6 col-xl-4">
            <div class="job-card d-flex gap-3 align-items-center">
                @include('partials.logo', ['company' => $c])
                <div class="flex-grow-1">
                    <a href="{{ route('companies.show', $c) }}" class="title">{{ $c->company_name }}</a>
                    <div class="small text-muted">{{ $c->industry?->name }} · {{ $c->city }}</div>
                </div>
                <form method="POST" action="{{ route('candidate.saved.company', $c) }}" class="z-up">@csrf
                    <button class="btn btn-sm btn-light" title="Remove"><i class="bi bi-x-lg"></i></button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-muted">No saved companies yet.</p>
    @endforelse
</div>
@endsection
