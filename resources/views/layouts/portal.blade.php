{{-- Dashboard layout shared by the Candidate, Company and Admin portals. A menu entry is [route(:param), icon, label]; a plain string starts a new group. --}}
@php
    $user = auth()->user();
    $menus = [
        'candidate' => [
            'Overview',
            ['candidate.dashboard', 'bi-grid-1x2', 'Dashboard'],
            'My profile',
            ['candidate.profile.edit', 'bi-person-vcard', 'My Biodata'],
            ['candidate.biodata.preview', 'bi-file-earmark-person', 'Biodata Preview / PDF'],
            'Job search',
            ['jobs.index', 'bi-search', 'Find Jobs'],
            ['companies.index', 'bi-buildings', 'Search Companies'],
            ['candidate.applications', 'bi-send-check', 'My Applications'],
            ['candidate.saved', 'bi-bookmark-heart', 'Saved Jobs & Companies'],
            'Account',
            ['account.password', 'bi-shield-lock', 'Change Password'],
        ],
        'company' => [
            'Overview',
            ['company.dashboard', 'bi-grid-1x2', 'Dashboard'],
            ['company.profile.edit', 'bi-building-gear', 'Company Profile'],
            'Hiring',
            ['company.jobs.index', 'bi-briefcase', 'Employee Requirements'],
            ['company.jobs.create', 'bi-plus-square', 'Post Requirement'],
            ['company.candidates.index', 'bi-people', 'Search Candidates'],
            ['company.shortlist.index', 'bi-star', 'Shortlisted Candidates'],
            'Account',
            ['account.password', 'bi-shield-lock', 'Change Password'],
        ],
        'admin' => [
            'Overview',
            ['admin.dashboard', 'bi-grid-1x2', 'Dashboard'],
            'Users',
            ['admin.candidates.index', 'bi-people', 'Candidates'],
            ['admin.companies.index', 'bi-buildings', 'Companies'],
            'Recruitment',
            ['admin.jobs.index', 'bi-briefcase', 'Job Postings'],
            ['admin.applications.index', 'bi-send-check', 'Applications'],
            'Masters',
            ['admin.categories.index', 'bi-diagram-3', 'Industry Categories'],
            ['admin.masters.index:qualifications', 'bi-mortarboard', 'Qualifications'],
            ['admin.masters.index:designations', 'bi-person-badge', 'Designations'],
            'Website',
            ['admin.pages.index', 'bi-file-text', 'Website Content'],
            ['admin.banners.index', 'bi-images', 'Banners'],
            ['admin.settings', 'bi-gear', 'Site Settings'],
            'Account',
            ['account.password', 'bi-shield-lock', 'Change Password'],
        ],
    ][$user->role];
    $initials = collect(preg_split('/\s+/', trim($user->name)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('');
    $portalName = ['candidate' => 'Candidate', 'company' => 'Company', 'admin' => 'Admin'][$user->role];
    $dashboard = $user->role . '.dashboard';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | ExperiencedFreshers.com</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body class="portal-body">
<a href="#main" class="visually-hidden-focusable btn btn-primary position-absolute m-2" style="z-index:2000">Skip to content</a>
<div class="portal">
    <aside class="portal-sidebar" id="sidebar" aria-label="{{ $portalName }} portal menu">
        <div class="d-flex align-items-center justify-content-between mb-4 px-2">
            <a class="sidebar-brand" href="{{ route('home') }}"><span class="brand-mark">EF</span><span>Experienced<span class="text-accent">Freshers</span></span></a>
            <button type="button" class="btn btn-sm btn-light d-lg-none" data-sidebar-close aria-label="Close menu"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="portal-badge mx-2 mb-3"><i class="bi bi-shield-check"></i>{{ $portalName }} Portal</div>
        <nav class="nav flex-column">
            @foreach($menus as $item)
                @if(is_string($item))
                    <div class="nav-group">{{ $item }}</div>
                    @continue
                @endif
                @php
                    [$route, $icon, $label] = $item;
                    [$name, $param] = array_pad(explode(':', $route), 2, null);
                    $url = $param ? route($name, $param) : route($name);
                    $active = $param ? request()->url() === $url
                        : (request()->routeIs($name) || (str_ends_with($name, '.index') && request()->routeIs(Str::beforeLast($name, '.index') . '.*') && !request()->routeIs('company.jobs.create')));
                @endphp
                <a class="nav-link @if($active) active @endif" href="{{ $url }}" @if($active) aria-current="page" @endif><i class="bi {{ $icon }}"></i><span>{{ $label }}</span></a>
            @endforeach
        </nav>
        <div class="sidebar-user mt-4">
            <span class="avatar">{{ $initials }}</span>
            <div class="min-w-0 flex-grow-1">
                <div class="name text-truncate">{{ $user->name }}</div>
                <div class="email text-truncate">{{ $user->email }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn btn-sm btn-light" title="Logout" aria-label="Logout" data-no-loading><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <div class="portal-main">
        <header class="portal-topbar">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <button class="btn btn-light d-lg-none" type="button" data-sidebar-open aria-label="Open menu" aria-controls="sidebar"><i class="bi bi-list fs-5"></i></button>
                <nav aria-label="breadcrumb" class="min-w-0">
                    <ol class="breadcrumb mb-0 flex-nowrap">
                        <li class="breadcrumb-item d-none d-sm-block"><a href="{{ route($dashboard) }}">{{ $portalName }}</a></li>
                        <li class="breadcrumb-item active text-truncate" aria-current="page">@yield('title', 'Dashboard')</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-light btn-sm d-none d-sm-inline-flex align-items-center gap-1"><i class="bi bi-globe2"></i> View website</a>
                <div class="dropdown">
                    <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                        <span class="avatar">{{ $initials }}</span>
                        <span class="d-none d-md-block text-start lh-sm">
                            <span class="d-block fw-bold small text-dark">{{ Str::limit($user->name, 22) }}</span>
                            <span class="d-block text-muted" style="font-size:.75rem">{{ $portalName }}</span>
                        </span>
                        <i class="bi bi-chevron-down small text-muted d-none d-md-block"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2 small text-muted text-truncate" style="max-width:240px">{{ $user->email }}</li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route($dashboard) }}"><i class="bi bi-grid-1x2 me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ route('account.password') }}"><i class="bi bi-shield-lock me-2"></i>Change password</a></li>
                        <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe2 me-2"></i>View website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger" data-no-loading><i class="bi bi-box-arrow-right me-2"></i>Logout</button></form></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="portal-content" id="main">
            <div class="page-header">
                <div class="min-w-0">
                    <h1>@yield('title', 'Dashboard')</h1>
                    @hasSection('subtitle')<p>@yield('subtitle')</p>@endif
                </div>
                @hasSection('actions')<div class="page-actions">@yield('actions')</div>@endif
            </div>

            @if($errors->any())
                <div class="alert alert-danger d-flex gap-3" role="alert">
                    <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                    <div><strong>Please correct the highlighted fields:</strong>
                        <ul class="mb-0 mt-1 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

{{-- Flash messages as toasts --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1090">
    @foreach(['success' => ['bi-check-circle-fill', 'text-success'], 'error' => ['bi-x-circle-fill', 'text-danger']] as $key => [$icon, $tone])
        @if(session($key))
            <div class="toast ef-toast align-items-center show" role="{{ $key === 'error' ? 'alert' : 'status' }}" aria-live="polite" aria-atomic="true" data-bs-delay="5000">
                <div class="d-flex align-items-start gap-2 p-3">
                    <i class="bi {{ $icon }} {{ $tone }} fs-5"></i>
                    <div class="flex-grow-1 small fw-semibold text-dark pt-1">{{ session($key) }}</div>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    @endforeach
</div>

{{-- Confirmation dialog used by forms with data-confirm --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content confirm-modal">
            <div class="modal-body text-center p-4">
                <span class="icon-tile danger mx-auto mb-3"><i class="bi bi-exclamation-triangle"></i></span>
                <h2 class="h5 mb-2" id="confirmTitle">Are you sure?</h2>
                <p class="text-muted small mb-4" data-confirm-text></p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger flex-fill" data-confirm-ok>Yes, continue</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
@stack('scripts')
</body>
</html>
