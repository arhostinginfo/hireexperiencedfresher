@extends('layouts.portal')

@section('title', 'Companies')
@section('subtitle', 'Review registrations, approve companies and feature them on the home page.')

@section('content')
<form method="GET" class="toolbar d-flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" class="form-control" style="max-width:320px" placeholder="Company, email or city" aria-label="Search">
    <select name="status" class="form-select" style="max-width:180px" aria-label="Status">
        <option value="">All statuses</option>
        @foreach(['pending', 'approved', 'rejected'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach
    </select>
    <button class="btn btn-primary">Filter</button>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Company</th><th>Industry</th><th>Type</th><th>City</th><th>Jobs</th><th>Registered</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($companies as $c)
                <tr>
                    <td><a href="{{ route('admin.companies.show', $c) }}" class="fw-semibold">{{ $c->company_name }}</a>
                        @if($c->is_featured)<i class="bi bi-star-fill text-warning" title="Featured"></i>@endif
                        @unless($c->user->is_active)<span class="badge-soft-red small">Login disabled</span>@endunless</td>
                    <td class="small">{{ $c->industry?->name }}</td>
                    <td>{{ $c->company_type }}</td>
                    <td>{{ $c->city }}</td>
                    <td>{{ $c->jobs_count }}</td>
                    <td class="small text-muted">{{ $c->created_at->format('d M Y') }}</td>
                    <td><span class="{{ ['approved' => 'badge-soft-green', 'pending' => 'badge-soft-yellow', 'rejected' => 'badge-soft-red'][$c->status] }}">{{ ucfirst($c->status) }}</span></td>
                    <td class="text-end text-nowrap">
                        @if($c->status !== 'approved')
                            <form method="POST" action="{{ route('admin.companies.approve', $c) }}" class="d-inline">@csrf @method('PATCH')
                                <button class="btn btn-sm btn-primary">Approve</button></form>
                        @endif
                        <a href="{{ route('admin.companies.show', $c) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.companies.edit', $c) }}" class="btn btn-sm btn-light" title="Edit"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No companies found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $companies->links() }}</div>
@endsection
