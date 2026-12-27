<article class="company-card">
    <div class="cover"></div>
    <div class="body">
        <div class="d-flex justify-content-between align-items-end mb-3">
            @include('partials.logo', ['company' => $c])
            <span class="badge-soft">{{ $c->company_type }}</span>
        </div>
        <a href="{{ route('companies.show', $c) }}" class="name d-block mb-1">{{ $c->company_name }}
            @if($c->is_featured)<i class="bi bi-patch-check-fill text-primary small" title="Featured company"></i>@endif
        </a>
        <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $c->city }}{{ $c->state ? ', ' . $c->state : '' }}</div>
        @if($c->profile)<p class="small text-muted mb-0">{{ Str::limit($c->profile, 95) }}</p>@endif
        <div class="foot">
            <span class="small fw-semibold text-truncate me-2" style="color:#374151">{{ $c->industry?->name }}</span>
            <span class="badge-soft-green flex-shrink-0">{{ $c->jobs_count }} {{ Str::plural('job', $c->jobs_count) }}</span>
        </div>
    </div>
</article>
