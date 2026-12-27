<div class="auth-side">
    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-white fw-bold mb-5"><span class="brand-mark">EF</span>ExperiencedFreshers.com</a>
    <span class="eyebrow mb-3" style="color:#ff9a4d">{{ $badge ?? 'Manufacturing careers' }}</span>
    <h2 class="mb-3">{!! $heading !!}</h2>
    <p class="mb-4" style="max-width:420px">{{ $text }}</p>
    <ul class="list-unstyled mb-0">
        @foreach($points as $p)
            <li class="mb-3 d-flex gap-2"><i class="bi bi-check-circle-fill"></i>{{ $p }}</li>
        @endforeach
    </ul>
    <div class="auth-quote d-flex align-items-center gap-3">
        <div class="avatar-stack">
            <span style="background:#4f46e5">QE</span><span style="background:#ff7a1a">CN</span><span style="background:#10b981">TR</span>
        </div>
        <div class="small">Built only for manufacturing — production, quality, CNC, tool room, maintenance, purchase and stores roles.</div>
    </div>
</div>
