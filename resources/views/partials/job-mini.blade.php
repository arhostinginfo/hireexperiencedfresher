<a href="{{ route('jobs.show', $job) }}" class="d-flex align-items-center gap-3 p-3 rounded-4 bg-white border job-mini" style="transition:box-shadow .2s">
    @include('partials.logo', ['company' => $job->company])
    <div class="flex-grow-1 min-w-0">
        <div class="fw-bold text-truncate" style="color:#111827">{{ $job->job_title }}</div>
        <div class="small text-muted text-truncate">{{ $job->company->company_name }} · {{ $job->job_location }}</div>
    </div>
    <div class="text-end flex-shrink-0 d-none d-sm-block">
        <div class="small fw-bold" style="color:#111827">{{ $job->salaryLabel() }}</div>
        <div class="small text-muted">{{ $job->experienceLabel() }}</div>
    </div>
    <i class="bi bi-chevron-right text-muted"></i>
</a>
