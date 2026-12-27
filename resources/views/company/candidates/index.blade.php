@extends('layouts.portal')

@section('title', 'Search Candidates')
@section('subtitle', 'Find candidates by skills, qualification, experience and location.')

@section('content')
<form method="GET" class="card mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small" for="qualification_id">Qualification</label>
                <select id="qualification_id" name="qualification_id" class="form-select">
                    <option value="">Any</option>
                    @foreach($qualifications as $q)<option value="{{ $q->id }}" @selected(($filters['qualification_id'] ?? '') == $q->id)>{{ $q->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small" for="experience_type">Experience</label>
                <select id="experience_type" name="experience_type" class="form-select">
                    <option value="">Any</option>
                    <option value="fresher" @selected(($filters['experience_type'] ?? '') === 'fresher')>Fresher</option>
                    <option value="experienced" @selected(($filters['experience_type'] ?? '') === 'experienced')>Experienced</option>
                </select>
            </div>
            <div class="col-6 col-md-1">
                <label class="form-label small" for="min_exp">Min yrs</label>
                <input type="number" step="0.5" min="0" id="min_exp" name="min_exp" value="{{ $filters['min_exp'] ?? '' }}" class="form-control">
            </div>
            <div class="col-6 col-md-1">
                <label class="form-label small" for="max_exp">Max yrs</label>
                <input type="number" step="0.5" min="0" id="max_exp" name="max_exp" value="{{ $filters['max_exp'] ?? '' }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label small" for="designation">Designation</label>
                <input id="designation" name="designation" list="designationList" value="{{ $filters['designation'] ?? '' }}" class="form-control">
                <datalist id="designationList">@foreach($designations as $d)<option value="{{ $d }}">@endforeach</datalist>
            </div>
            <div class="col-md-2">
                <label class="form-label small" for="skills">Skills</label>
                <input id="skills" name="skills" value="{{ $filters['skills'] ?? '' }}" class="form-control" placeholder="e.g. CNC">
            </div>
            <div class="col-md-1 d-grid"><button class="btn btn-primary" aria-label="Search"><i class="bi bi-search"></i></button></div>
        </div>
    </div>
</form>

<p class="text-muted">{{ $candidates->total() }} {{ Str::plural('candidate', $candidates->total()) }} found</p>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Candidate</th><th>Qualification</th><th>Experience</th><th>Skills</th><th>Location</th><th>Expected</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($candidates as $c)
                <tr>
                    <td>
                        <a href="{{ route('company.candidates.show', $c) }}" class="fw-semibold">{{ $c->full_name }}</a>
                        <div class="small text-muted">{{ $c->current_designation ?: $c->preferred_designation }}</div>
                    </td>
                    <td class="small">{{ $c->educations->first()?->qualification?->name }}</td>
                    <td>{{ $c->isFresher() ? 'Fresher' : $c->total_experience . ' yrs' }}</td>
                    <td class="small">{{ Str::limit($c->technical_skills, 50) }}</td>
                    <td>{{ $c->city }}</td>
                    <td class="small">{{ $c->expected_salary ? '₹' . number_format($c->expected_salary / 100000, 1) . ' L' : '—' }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('company.candidates.show', $c) }}" class="btn btn-sm btn-light" title="View biodata"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('company.candidates.pdf', $c) }}" class="btn btn-sm btn-light" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                        @if(in_array($c->id, $shortlistedIds))
                            <span class="btn btn-sm btn-light text-warning" title="Shortlisted"><i class="bi bi-star-fill"></i></span>
                        @else
                            <form method="POST" action="{{ route('company.shortlist.store', $c) }}" class="d-inline">@csrf
                                <button class="btn btn-sm btn-light" title="Shortlist"><i class="bi bi-star"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No candidates match your search.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $candidates->links() }}</div>
@endsection
