@extends('layouts.portal')

@section('title', 'Applications: ' . $job->job_title)
@section('subtitle')<i class="bi bi-geo-alt"></i> {{ $job->job_location }} · {{ $job->experienceLabel() }} · {{ $applications->total() }} {{ Str::plural('application', $applications->total()) }} — change a status to update the candidate.@endsection
@section('actions')<a href="{{ route('company.jobs.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>All requirements</a>@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Candidate</th><th>Qualification</th><th>Experience</th><th>City</th><th>Applied</th><th>Status</th><th class="text-end">Biodata</th></tr></thead>
            <tbody>
            @forelse($applications as $a)
                @php $c = $a->candidate; @endphp
                <tr>
                    <td>
                        <a href="{{ route('company.candidates.show', $c) }}" class="fw-semibold">{{ $c->full_name }}</a>
                        @if(in_array($c->id, $shortlistedIds))<i class="bi bi-star-fill text-warning ms-1" title="Shortlisted"></i>@endif
                        <div class="small text-muted">{{ $c->current_designation ?: $c->preferred_designation }}</div>
                    </td>
                    <td class="small">{{ $c->educations->first()?->qualification?->name }}</td>
                    <td>{{ $c->isFresher() ? 'Fresher' : $c->total_experience . ' yrs' }}</td>
                    <td>{{ $c->city }}</td>
                    <td class="small text-muted">{{ $a->created_at->format('d M Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('company.applications.update', $a) }}">@csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm" style="min-width:140px" onchange="this.form.submit()" aria-label="Application status">
                                @foreach(\App\Models\JobApplication::STATUSES as $k => $l)<option value="{{ $k }}" @selected($a->status === $k)>{{ $l }}</option>@endforeach
                            </select>
                        </form>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('company.candidates.show', $c) }}" class="btn btn-sm btn-light" title="View biodata"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('company.candidates.pdf', $c) }}" class="btn btn-sm btn-light" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No applications for this requirement yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection
