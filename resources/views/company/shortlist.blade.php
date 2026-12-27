@extends('layouts.portal')

@section('title', 'Shortlisted Candidates')
@section('subtitle', 'Candidates you have shortlisted for your requirements.')

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Candidate</th><th>Contact</th><th>Experience</th><th>Requirement</th><th>Notes</th><th>Last contacted</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($shortlists as $s)
                @php $c = $s->candidate; @endphp
                <tr id="contact-{{ $s->id }}">
                    <td><a href="{{ route('company.candidates.show', $c) }}" class="fw-semibold">{{ $c->full_name }}</a>
                        <div class="small text-muted">{{ $c->educations->first()?->qualification?->name }}</div></td>
                    <td class="small text-break" style="max-width:200px">{{ $c->contact_mobile }}<br><a href="mailto:{{ $c->contact_email }}">{{ $c->contact_email }}</a></td>
                    <td>{{ $c->isFresher() ? 'Fresher' : $c->total_experience . ' yrs' }}</td>
                    <td class="small">{{ $s->job?->job_title ?? 'General' }}</td>
                    <td class="small">{{ Str::limit($s->notes, 60) }}</td>
                    <td class="small text-muted">{{ $s->last_contacted_at?->format('d M Y H:i') ?? '—' }}</td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#contactModal{{ $s->id }}"><i class="bi bi-envelope"></i> Contact</button>
                        <a href="{{ route('company.candidates.pdf', $c) }}" class="btn btn-sm btn-light" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                        <form method="POST" action="{{ route('company.shortlist.destroy', $s) }}" class="d-inline" data-confirm="Remove from shortlist?" data-confirm-button="Remove">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Remove"><i class="bi bi-x-lg"></i></button>
                        </form>

                        <div class="modal fade text-start" id="contactModal{{ $s->id }}" tabindex="-1" aria-labelledby="contactLabel{{ $s->id }}" aria-hidden="true">
                            <div class="modal-dialog"><div class="modal-content">
                                <form method="POST" action="{{ route('company.shortlist.contact', $s) }}">@csrf
                                    <div class="modal-header"><h5 class="modal-title" id="contactLabel{{ $s->id }}">Contact {{ $c->full_name }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                                    <div class="modal-body text-wrap">
                                        <p class="small text-muted">The candidate receives this message by email and an SMS alert. Replies come to your contact email.</p>
                                        <div class="mb-3"><label class="form-label" for="subject{{ $s->id }}">Subject</label>
                                            <input id="subject{{ $s->id }}" name="subject" class="form-control" value="Interview call{{ $s->job ? ' - ' . $s->job->job_title : '' }}" required></div>
                                        <div><label class="form-label" for="message{{ $s->id }}">Message</label>
                                            <textarea id="message{{ $s->id }}" name="message" rows="5" class="form-control" required placeholder="Interview date, time, venue and documents to carry..."></textarea></div>
                                    </div>
                                    <div class="modal-footer"><button class="btn btn-primary">Send</button></div>
                                </form>
                            </div></div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No shortlisted candidates yet. <a href="{{ route('company.candidates.index') }}">Search candidates</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $shortlists->links() }}</div>
@endsection
