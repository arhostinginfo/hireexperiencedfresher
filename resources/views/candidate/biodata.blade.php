@extends('layouts.portal')

@section('title', 'Biodata Preview')
@section('subtitle', 'This is how companies see your biodata. Download it as a PDF any time.')

@section('actions')
    <a href="{{ route('candidate.profile.edit') }}" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-1"></i> Update Biodata</a>
    @if($ready)
        <a href="{{ route('candidate.biodata.pdf') }}" class="btn btn-primary" data-no-loading><i class="bi bi-file-earmark-pdf me-1"></i> Download PDF</a>
    @endif
@endsection

@section('content')
@unless($ready)
    <div class="alert alert-warning">Complete your personal details and education to download your biodata as PDF.</div>
@endunless

<div class="small text-muted mb-3"><i class="bi bi-palette me-1"></i> Template: <strong>Classic Professional</strong>. Multiple professional resume templates are planned as a future enhancement.</div>

<div class="biodata-sheet">
    @include('biodata.template')
</div>
@endsection
