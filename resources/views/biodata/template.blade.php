{{-- Professional biodata generated automatically from candidate data. Used for preview and PDF (DomPDF-safe: tables, no flexbox). --}}
@php
    $money = fn ($v) => $v ? 'Rs. ' . number_format($v) . ' per annum' : '—';
    $list = fn ($v) => collect(preg_split('/\s*[,\n]\s*/', (string) $v))->filter()->values();
@endphp
@if($forPdf ?? false)
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Biodata - {{ $p->full_name }}</title></head><body style="margin:0">
@endif
<div style="font-family: DejaVu Sans, Arial, sans-serif; color:#25324b; font-size:12px; line-height:1.5;">
    <table width="100%" cellspacing="0" cellpadding="0" style="background:#4640de; color:#fff;">
        <tr>
            <td style="padding:24px 28px; vertical-align:middle;">
                <div style="font-size:26px; font-weight:bold; letter-spacing:.5px;">{{ $p->full_name }}</div>
                <div style="font-size:14px; margin-top:4px; opacity:.9;">
                    {{ $p->isFresher() ? 'Fresher' . ($p->preferred_designation ? ' – ' . $p->preferred_designation : '') : $p->current_designation . ' | ' . rtrim(rtrim(number_format($p->total_experience, 1), '0'), '.') . ' years experience' }}
                </div>
                <div style="margin-top:10px; font-size:11px;">
                    {{ $p->contact_mobile }} &nbsp;|&nbsp; {{ $p->contact_email }} &nbsp;|&nbsp; {{ $p->city }}{{ $p->state ? ', ' . $p->state : '' }}
                </div>
            </td>
            @if($photo)
                <td style="width:110px; padding:18px 28px 18px 0; text-align:right; vertical-align:middle;">
                    <img src="{{ $photo }}" alt="Photograph" style="width:96px; height:110px; object-fit:cover; border:3px solid #fff;">
                </td>
            @endif
        </tr>
    </table>

    <div style="padding:20px 28px;">
        @php $h = 'font-size:13px; font-weight:bold; color:#4640de; text-transform:uppercase; letter-spacing:1px; border-bottom:2px solid #d6ddeb; padding-bottom:4px; margin:18px 0 8px;'; @endphp

        <div style="{{ $h }}">Personal Details</div>
        <table width="100%" cellspacing="0" cellpadding="3">
            <tr><td width="28%" style="color:#7c8493">Name</td><td>{{ $p->full_name }}</td></tr>
            <tr><td style="color:#7c8493">Date of Birth</td><td>{{ $p->dob?->format('d M Y') ?? '—' }}</td></tr>
            <tr><td style="color:#7c8493">Gender</td><td>{{ ucfirst($p->gender ?? '—') }}</td></tr>
            <tr><td style="color:#7c8493">Address</td><td>{{ $p->address }}{{ $p->city ? ', ' . $p->city : '' }}{{ $p->state ? ', ' . $p->state : '' }}</td></tr>
            <tr><td style="color:#7c8493">Contact</td><td>{{ $p->contact_mobile }} / {{ $p->contact_email }}</td></tr>
        </table>

        <div style="{{ $h }}">Education</div>
        <table width="100%" cellspacing="0" cellpadding="5" style="border-collapse:collapse;">
            <tr style="background:#f8f8fd; font-weight:bold;">
                <td style="border:1px solid #d6ddeb">Qualification</td><td style="border:1px solid #d6ddeb">Specialization</td>
                <td style="border:1px solid #d6ddeb">University / Board</td><td style="border:1px solid #d6ddeb" width="12%">Passing Year</td>
            </tr>
            @forelse($p->educations as $e)
                <tr>
                    <td style="border:1px solid #d6ddeb">{{ $e->qualification?->name }}</td><td style="border:1px solid #d6ddeb">{{ $e->specialization ?: '—' }}</td>
                    <td style="border:1px solid #d6ddeb">{{ $e->university }}</td><td style="border:1px solid #d6ddeb">{{ $e->passing_year }}</td>
                </tr>
            @empty
                <tr><td colspan="4" style="border:1px solid #d6ddeb; color:#7c8493">Not added yet</td></tr>
            @endforelse
        </table>

        <div style="{{ $h }}">Experience &amp; Employment</div>
        <table width="100%" cellspacing="0" cellpadding="3">
            <tr><td width="28%" style="color:#7c8493">Experience</td><td>{{ $p->isFresher() ? 'Fresher' : 'Experienced' }}</td></tr>
            @unless($p->isFresher())
                <tr><td style="color:#7c8493">Current Company</td><td>{{ $p->current_company }}</td></tr>
                <tr><td style="color:#7c8493">Designation</td><td>{{ $p->current_designation }}</td></tr>
                <tr><td style="color:#7c8493">Total Experience</td><td>{{ rtrim(rtrim(number_format($p->total_experience, 1), '0'), '.') }} years</td></tr>
            @endunless
        </table>

        <div style="{{ $h }}">Skills</div>
        <table width="100%" cellspacing="0" cellpadding="3">
            <tr><td width="28%" style="color:#7c8493; vertical-align:top">Technical Skills</td><td>{{ $list($p->technical_skills)->join(', ') ?: '—' }}</td></tr>
            <tr><td style="color:#7c8493; vertical-align:top">Software Knowledge</td><td>{{ $list($p->software_knowledge)->join(', ') ?: '—' }}</td></tr>
            <tr><td style="color:#7c8493; vertical-align:top">Core Competencies</td><td>{{ $list($p->core_competencies)->join(', ') ?: '—' }}</td></tr>
        </table>

        <div style="{{ $h }}">Manufacturing Skills</div>
        <div>
            @forelse(array_merge($p->manufacturing_skills ?? [], $list($p->other_manufacturing_skills)->all()) as $s)
                <span style="display:inline-block; border:1px solid #4640de; color:#4640de; padding:2px 10px; margin:0 6px 6px 0;">{{ $s }}</span>
            @empty
                <span style="color:#7c8493">—</span>
            @endforelse
        </div>

        <div style="{{ $h }}">Salary</div>
        <table width="100%" cellspacing="0" cellpadding="3">
            @unless($p->isFresher())<tr><td width="28%" style="color:#7c8493">Current Salary</td><td>{{ $money($p->current_salary) }}</td></tr>@endunless
            <tr><td width="28%" style="color:#7c8493">Expected Salary</td><td>{{ $money($p->expected_salary) }}</td></tr>
        </table>

        <div style="{{ $h }}">Preferences</div>
        <table width="100%" cellspacing="0" cellpadding="3">
            <tr><td width="28%" style="color:#7c8493">Preferred Location</td><td>{{ $p->preferred_location ?: '—' }}</td></tr>
            <tr><td style="color:#7c8493">Preferred Industry</td><td>{{ $p->preferredIndustry?->name ?? '—' }}</td></tr>
            <tr><td style="color:#7c8493">Preferred Designation</td><td>{{ $p->preferred_designation ?: '—' }}</td></tr>
        </table>

        <div style="{{ $h }}">Declaration</div>
        <p style="margin:0">I hereby declare that the information furnished above is true to the best of my knowledge.</p>
        <table width="100%" style="margin-top:24px"><tr>
            <td>Place: {{ $p->city }}<br>Date: {{ now()->format('d M Y') }}</td>
            <td style="text-align:right; vertical-align:bottom"><strong>{{ $p->full_name }}</strong></td>
        </tr></table>
    </div>
    <div style="text-align:center; font-size:9px; color:#7c8493; padding:6px 0 12px;">Generated by ExperiencedFreshers.com</div>
</div>
@if($forPdf ?? false)
</body></html>
@endif
