@extends('layouts.portal')

@section('title', 'Candidate Biodata')
@section('subtitle', 'Review the full biodata, shortlist or contact the candidate.')

@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="biodata-sheet">@include('biodata.template', ['p' => $candidate])</div>
    </div>
    <div class="col-xl-4">
        <div class="card mb-3"><div class="card-body">
            <a href="{{ route('company.candidates.pdf', $candidate) }}" class="btn btn-primary w-100 mb-2"><i class="bi bi-file-earmark-pdf me-1"></i> Download Biodata PDF</a>
            @if($candidate->resume_path)
                <a href="{{ route('documents.show', [$candidate, 'resume']) }}" target="_blank" class="btn btn-outline-primary w-100 mb-2"><i class="bi bi-file-earmark-text me-1"></i> Uploaded Resume</a>
            @endif
            @foreach($candidate->certificates as $cert)
                <a href="{{ route('documents.show', [$candidate, 'certificate', $cert]) }}" target="_blank" class="d-block small mb-1"><i class="bi bi-award me-1"></i>{{ $cert->title }}</a>
            @endforeach
        </div></div>

        <div class="card"><div class="card-body">
            <h2 class="h6 mb-3"><i class="bi bi-star me-1 text-warning"></i>{{ $shortlist ? 'Shortlisted' : 'Shortlist this candidate' }}</h2>
            <form method="POST" action="{{ $shortlist ? route('company.shortlist.update', $shortlist) : route('company.shortlist.store', $candidate) }}">
                @csrf @if($shortlist) @method('PATCH') @endif
                <div class="mb-2">
                    <label class="form-label small" for="job_requirement_id">For requirement</label>
                    <select id="job_requirement_id" name="job_requirement_id" class="form-select form-select-sm">
                        <option value="">General</option>
                        @foreach($jobs as $id => $title)<option value="{{ $id }}" @selected($shortlist?->job_requirement_id == $id)>{{ $title }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small" for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="2" class="form-control form-control-sm">{{ $shortlist?->notes }}</textarea>
                </div>
                <button class="btn btn-sm btn-primary">{{ $shortlist ? 'Update record' : 'Shortlist' }}</button>
            </form>
            @if($shortlist)
                <hr>
                <a href="{{ route('company.shortlist.index') }}#contact-{{ $shortlist->id }}" class="small"><i class="bi bi-envelope me-1"></i>Contact this candidate</a>
            @endif
        </div></div>
    </div>
</div>
@endsection
