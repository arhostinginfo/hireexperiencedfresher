@extends('layouts.portal')

@section('title', 'Candidate Applications')
@section('subtitle', 'All applications across companies, with their current status.')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    @foreach(\App\Models\JobApplication::STATUSES as $k => $l)
        <a href="{{ route('admin.applications.index', ['status' => $k]) }}" class="badge text-bg-{{ (new \App\Models\JobApplication(['status' => $k]))->statusColor() }} p-2 text-decoration-none">{{ $l }}: {{ $statusCounts[$k] ?? 0 }}</a>
    @endforeach
</div>
<form method="GET" class="toolbar d-flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" class="form-control" style="max-width:320px" placeholder="Candidate, job or company" aria-label="Search">
    <select name="status" class="form-select" style="max-width:180px" aria-label="Status">
        <option value="">All statuses</option>
        @foreach(\App\Models\JobApplication::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach
    </select>
    <button class="btn btn-primary">Filter</button>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Candidate</th><th>Job</th><th>Company</th><th>Applied</th><th>Updated</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($applications as $a)
                <tr>
                    <td><a href="{{ route('admin.candidates.show', $a->candidate) }}">{{ $a->candidate->full_name }}</a></td>
                    <td>{{ $a->job->job_title }}</td>
                    <td><a href="{{ route('admin.companies.show', $a->job->company) }}">{{ $a->job->company->company_name }}</a></td>
                    <td class="small text-muted">{{ $a->created_at->format('d M Y') }}</td>
                    <td class="small text-muted">{{ $a->updated_at->diffForHumans() }}</td>
                    <td><span class="badge text-bg-{{ $a->statusColor() }}">{{ $a->statusLabel() }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No applications found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $applications->links() }}</div>
@endsection
