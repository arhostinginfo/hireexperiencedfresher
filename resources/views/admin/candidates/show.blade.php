@extends('layouts.portal')

@section('title', $candidate->full_name)

@section('content')
<div class="row g-4">
    <div class="col-xl-8"><div class="biodata-sheet">@include('biodata.template', ['p' => $candidate])</div></div>
    <div class="col-xl-4">
        <div class="card mb-3"><div class="card-body">
            <p class="small mb-1"><strong>Login email:</strong> {{ $candidate->user->email }}</p>
            <p class="small mb-1"><strong>Mobile:</strong> {{ $candidate->user->mobile }}</p>
            <p class="small mb-3"><strong>Email verified:</strong> {{ $candidate->user->email_verified_at?->format('d M Y') ?? 'No' }}</p>
            <a href="{{ route('admin.candidates.pdf', $candidate) }}" class="btn btn-primary w-100 mb-2"><i class="bi bi-file-earmark-pdf me-1"></i> Download PDF</a>
            @if($candidate->resume_path)<a href="{{ route('documents.show', [$candidate, 'resume']) }}" target="_blank" class="btn btn-outline-primary w-100 mb-2">Uploaded resume</a>@endif
            @foreach($candidate->certificates as $cert)
                <a href="{{ route('documents.show', [$candidate, 'certificate', $cert]) }}" target="_blank" class="d-block small"><i class="bi bi-award me-1"></i>{{ $cert->title }}</a>
            @endforeach
            <div class="d-flex gap-2 mt-3">
                <form method="POST" action="{{ route('admin.candidates.toggle', $candidate) }}">@csrf @method('PATCH')
                    <button class="btn btn-sm btn-outline-primary">{{ $candidate->user->is_active ? 'Deactivate' : 'Activate' }}</button></form>
                <form method="POST" action="{{ route('admin.candidates.destroy', $candidate) }}" data-confirm="Permanently delete this candidate?" data-confirm-button="Delete">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button></form>
            </div>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="h6">Applications ({{ $candidate->applications->count() }})</h2>
            <ul class="list-group list-group-flush">
                @forelse($candidate->applications as $a)
                    <li class="list-group-item px-0 small d-flex justify-content-between">
                        <span>{{ $a->job->job_title }} — {{ $a->job->company->company_name }}</span>
                        <span class="badge text-bg-{{ $a->statusColor() }}">{{ $a->statusLabel() }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 small text-muted">None</li>
                @endforelse
            </ul>
        </div></div>
    </div>
</div>
@endsection
