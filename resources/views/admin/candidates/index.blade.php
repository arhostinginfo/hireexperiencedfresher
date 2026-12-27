@extends('layouts.portal')

@section('title', 'Candidates')
@section('subtitle', 'Registered candidates — view, activate / deactivate or delete.')

@section('content')
<form method="GET" class="toolbar d-flex flex-wrap gap-2">
    <input name="q" value="{{ request('q') }}" class="form-control" style="max-width:320px" placeholder="Name, email or mobile" aria-label="Search">
    <select name="experience_type" class="form-select" style="max-width:180px" aria-label="Experience">
        <option value="">All</option>
        <option value="fresher" @selected(request('experience_type') === 'fresher')>Fresher</option>
        <option value="experienced" @selected(request('experience_type') === 'experienced')>Experienced</option>
    </select>
    <button class="btn btn-primary">Filter</button>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Name</th><th>Email / Mobile</th><th>Experience</th><th>City</th><th>Applications</th><th>Registered</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($candidates as $c)
                <tr>
                    <td><a href="{{ route('admin.candidates.show', $c) }}" class="fw-semibold">{{ $c->full_name }}</a></td>
                    <td class="small">{{ $c->user->email }}<br>{{ $c->user->mobile }}</td>
                    <td>{{ $c->isFresher() ? 'Fresher' : $c->total_experience . ' yrs' }}</td>
                    <td>{{ $c->city ?: '—' }}</td>
                    <td>{{ $c->applications_count }}</td>
                    <td class="small text-muted">{{ $c->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="{{ $c->user->is_active ? 'badge-soft-green' : 'badge-soft-red' }}">{{ $c->user->is_active ? 'Active' : 'Inactive' }}</span>
                        @unless($c->user->email_verified_at)<span class="badge-soft-yellow small">Unverified</span>@endunless
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.candidates.show', $c) }}" class="btn btn-sm btn-light" title="View"><i class="bi bi-eye"></i></a>
                        <form method="POST" action="{{ route('admin.candidates.toggle', $c) }}" class="d-inline">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-light" title="{{ $c->user->is_active ? 'Deactivate' : 'Activate' }}"><i class="bi {{ $c->user->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i></button></form>
                        <form method="POST" action="{{ route('admin.candidates.destroy', $c) }}" class="d-inline" data-confirm="Permanently delete this candidate and all their data?" data-confirm-button="Delete">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No candidates found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $candidates->links() }}</div>
@endsection
