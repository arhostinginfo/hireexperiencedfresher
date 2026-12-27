@extends('layouts.portal')

@section('title', 'My Biodata')
@section('subtitle', 'Keep your details up to date — your biodata is generated from this information.')

@php
    $v = fn ($f, $d = null) => old($f, $profile->{$f} ?? $d);
    $educations = old('educations', $profile->educations->map(fn ($e) => $e->only(['qualification_id', 'specialization', 'university', 'passing_year']))->all());
    if (empty($educations)) { $educations = [['qualification_id' => '', 'specialization' => '', 'university' => '', 'passing_year' => '']]; }
    $mfg = old('manufacturing_skills', $profile->manufacturing_skills ?? []);
@endphp

@section('content')
<form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data" novalidate>
    @csrf @method('PUT')

    {{-- Personal Details --}}
    <div class="card mb-4"><div class="card-body p-4">
        <h2 class="h5 mb-3"><i class="bi bi-person text-primary me-2"></i>Personal Details</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="full_name">Name</label>
                <input id="full_name" name="full_name" value="{{ $v('full_name') }}" class="form-control @error('full_name') is-invalid @enderror" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="dob">Date of birth</label>
                <input type="date" id="dob" name="dob" value="{{ old('dob', $profile->dob?->format('Y-m-d')) }}" class="form-control @error('dob') is-invalid @enderror" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="gender">Gender</label>
                <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                    <option value="">Select</option>
                    @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $k => $l)<option value="{{ $k }}" @selected($v('gender') === $k)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="address">Address</label>
                <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ $v('address') }}</textarea>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="city">City</label>
                <input id="city" name="city" value="{{ $v('city') }}" class="form-control @error('city') is-invalid @enderror" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="state">State</label>
                <input id="state" name="state" value="{{ $v('state') }}" class="form-control @error('state') is-invalid @enderror" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="contact_mobile">Contact mobile</label>
                <input id="contact_mobile" name="contact_mobile" value="{{ $v('contact_mobile') }}" maxlength="10" inputmode="numeric" class="form-control @error('contact_mobile') is-invalid @enderror" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="contact_email">Contact email</label>
                <input type="email" id="contact_email" name="contact_email" value="{{ $v('contact_email') }}" class="form-control @error('contact_email') is-invalid @enderror" required>
            </div>
        </div>
    </div></div>

    {{-- Education --}}
    <div class="card mb-4"><div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0"><i class="bi bi-mortarboard text-primary me-2"></i>Education</h2>
            <button type="button" class="btn btn-outline-primary btn-sm" id="addEducation"><i class="bi bi-plus"></i> Add qualification</button>
        </div>
        <div id="educationRows">
            @foreach($educations as $i => $e)
                <div class="row g-2 align-items-end mb-3 edu-row border-bottom pb-3">
                    <div class="col-md-4">
                        <label class="form-label small">Qualification</label>
                        <select name="educations[{{ $i }}][qualification_id]" class="form-select @error("educations.$i.qualification_id") is-invalid @enderror" required>
                            <option value="">Select</option>
                            @foreach($qualifications as $q)<option value="{{ $q->id }}" @selected(($e['qualification_id'] ?? '') == $q->id)>{{ $q->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Specialization</label>
                        <input name="educations[{{ $i }}][specialization]" value="{{ $e['specialization'] ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">University / Board</label>
                        <input name="educations[{{ $i }}][university]" value="{{ $e['university'] ?? '' }}" class="form-control @error("educations.$i.university") is-invalid @enderror" required>
                    </div>
                    <div class="col-8 col-md-1">
                        <label class="form-label small">Passing year</label>
                        <input type="number" name="educations[{{ $i }}][passing_year]" value="{{ $e['passing_year'] ?? '' }}" min="1970" max="{{ date('Y') + 5 }}" class="form-control @error("educations.$i.passing_year") is-invalid @enderror" required>
                    </div>
                    <div class="col-4 col-md-1 text-end">
                        <button type="button" class="btn btn-light remove-edu" aria-label="Remove qualification"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            @endforeach
        </div>
    </div></div>

    {{-- Experience & Employment --}}
    <div class="card mb-4"><div class="card-body p-4">
        <h2 class="h5 mb-3"><i class="bi bi-briefcase text-primary me-2"></i>Experience &amp; Employment</h2>
        <div class="mb-3">
            @foreach(['fresher' => 'Fresher', 'experienced' => 'Experienced'] as $k => $l)
                <div class="form-check form-check-inline">
                    <input class="form-check-input exp-type" type="radio" name="experience_type" id="exp_{{ $k }}" value="{{ $k }}" @checked($v('experience_type', 'fresher') === $k)>
                    <label class="form-check-label fw-semibold" for="exp_{{ $k }}">{{ $l }}</label>
                </div>
            @endforeach
        </div>
        <div class="row g-3" id="employmentFields">
            <div class="col-md-5">
                <label class="form-label" for="current_company">Current company</label>
                <input id="current_company" name="current_company" value="{{ $v('current_company') }}" class="form-control @error('current_company') is-invalid @enderror">
                @error('current_company')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="current_designation">Designation</label>
                <input id="current_designation" name="current_designation" list="designationList" value="{{ $v('current_designation') }}" class="form-control @error('current_designation') is-invalid @enderror">
                @error('current_designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label" for="total_experience">Total experience (years)</label>
                <input type="number" step="0.5" min="0" max="50" id="total_experience" name="total_experience" value="{{ $v('total_experience') }}" class="form-control @error('total_experience') is-invalid @enderror">
                @error('total_experience')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div></div>

    {{-- Skills --}}
    <div class="card mb-4"><div class="card-body p-4">
        <h2 class="h5 mb-3"><i class="bi bi-tools text-primary me-2"></i>Skills</h2>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="technical_skills">Technical skills</label>
                <textarea id="technical_skills" name="technical_skills" rows="3" class="form-control @error('technical_skills') is-invalid @enderror" placeholder="e.g. GD&T, PPAP, CNC programming" required>{{ $v('technical_skills') }}</textarea>
                <div class="form-text">Separate with commas.</div>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="software_knowledge">Software knowledge</label>
                <textarea id="software_knowledge" name="software_knowledge" rows="3" class="form-control" placeholder="e.g. AutoCAD, SolidWorks, SAP, MS Excel">{{ $v('software_knowledge') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="core_competencies">Core competencies</label>
                <textarea id="core_competencies" name="core_competencies" rows="3" class="form-control" placeholder="e.g. Root cause analysis, Team handling">{{ $v('core_competencies') }}</textarea>
            </div>
        </div>
    </div></div>

    {{-- Manufacturing Skills --}}
    <div class="card mb-4"><div class="card-body p-4">
        <h2 class="h5 mb-3"><i class="bi bi-gear-wide-connected text-primary me-2"></i>Manufacturing Skills</h2>
        <div class="d-flex flex-wrap gap-3 mb-3">
            @foreach(\App\Models\CandidateProfile::MANUFACTURING_SKILLS as $s)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="manufacturing_skills[]" value="{{ $s }}" id="mfg_{{ Str::slug($s) }}" @checked(in_array($s, $mfg))>
                    <label class="form-check-label" for="mfg_{{ Str::slug($s) }}">{{ $s }}</label>
                </div>
            @endforeach
        </div>
        <label class="form-label" for="other_manufacturing_skills">Other manufacturing skills (etc.)</label>
        <input id="other_manufacturing_skills" name="other_manufacturing_skills" value="{{ $v('other_manufacturing_skills') }}" class="form-control" placeholder="e.g. Welding, Painting, Assembly">
    </div></div>

    {{-- Salary & Preferences --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card h-100"><div class="card-body p-4">
                <h2 class="h5 mb-3"><i class="bi bi-currency-rupee text-primary me-2"></i>Salary <small class="text-muted fw-normal fs-6">(₹ per annum)</small></h2>
                <div class="mb-3" id="currentSalaryWrap">
                    <label class="form-label" for="current_salary">Current salary</label>
                    <input type="number" min="0" step="1000" id="current_salary" name="current_salary" value="{{ $v('current_salary') }}" class="form-control @error('current_salary') is-invalid @enderror">
                </div>
                <div>
                    <label class="form-label" for="expected_salary">Expected salary</label>
                    <input type="number" min="0" step="1000" id="expected_salary" name="expected_salary" value="{{ $v('expected_salary') }}" class="form-control @error('expected_salary') is-invalid @enderror">
                </div>
            </div></div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100"><div class="card-body p-4">
                <h2 class="h5 mb-3"><i class="bi bi-sliders text-primary me-2"></i>Preferences</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="preferred_location">Preferred location</label>
                        <input id="preferred_location" name="preferred_location" value="{{ $v('preferred_location') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="preferred_designation">Preferred designation</label>
                        <input id="preferred_designation" name="preferred_designation" list="designationList" value="{{ $v('preferred_designation') }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="preferred_industry_id">Preferred industry</label>
                        <select id="preferred_industry_id" name="preferred_industry_id" class="form-select">
                            <option value="">Any</option>
                            @foreach($industries as $ind)
                                <option value="{{ $ind->id }}" @selected($v('preferred_industry_id') == $ind->id)>{{ $ind->name }}</option>
                                @foreach($ind->children as $sub)<option value="{{ $sub->id }}" @selected($v('preferred_industry_id') == $sub->id)>&nbsp;&nbsp;— {{ $sub->name }}</option>@endforeach
                            @endforeach
                        </select>
                    </div>
                </div>
            </div></div>
        </div>
    </div>
    <datalist id="designationList">@foreach($designations as $d)<option value="{{ $d }}">@endforeach</datalist>

    {{-- Documents --}}
    <div class="card mb-4"><div class="card-body p-4">
        <h2 class="h5 mb-3"><i class="bi bi-folder2-open text-primary me-2"></i>Documents</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="photo">Photograph <small class="text-muted fw-normal">(JPG/PNG, max 1 MB)</small></label>
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png" class="form-control @error('photo') is-invalid @enderror">
                @if($profile->photo_path)<a href="{{ route('documents.show', [$profile, 'photo']) }}" target="_blank" class="small">View current photograph</a>@endif
            </div>
            <div class="col-md-6">
                <label class="form-label" for="resume">Resume <small class="text-muted fw-normal">(PDF/DOC/DOCX, max 2 MB)</small></label>
                <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" class="form-control @error('resume') is-invalid @enderror">
                @if($profile->resume_path)<a href="{{ route('documents.show', [$profile, 'resume']) }}" target="_blank" class="small">View current resume</a>@endif
            </div>
        </div>
    </div></div>

    <div class="form-actions mb-5">
        <span class="small text-muted"><span class="text-danger fw-bold">*</span> Required fields</span>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('candidate.biodata.preview') }}" class="btn btn-outline-primary"><i class="bi bi-eye me-1"></i>Preview</a>
            <button class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i> Save &amp; Generate Biodata</button>
        </div>
    </div>
</form>

{{-- Certificates (separate upload form) --}}
<div class="card mb-4"><div class="card-body p-4">
    <h2 class="h5 mb-3"><i class="bi bi-award text-primary me-2"></i>Certificates</h2>
    <ul class="list-group list-group-flush mb-3">
        @forelse($profile->certificates as $c)
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <a href="{{ route('documents.show', [$profile, 'certificate', $c]) }}" target="_blank"><i class="bi bi-file-earmark me-1"></i>{{ $c->title }}</a>
                <form method="POST" action="{{ route('candidate.certificates.destroy', $c) }}" data-confirm="Remove this certificate?" data-confirm-button="Remove">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-light"><i class="bi bi-trash"></i></button>
                </form>
            </li>
        @empty
            <li class="list-group-item px-0 text-muted">No certificates uploaded.</li>
        @endforelse
    </ul>
    <form method="POST" action="{{ route('candidate.certificates.store') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-5"><label class="form-label small" for="cert_title">Certificate title</label><input id="cert_title" name="title" class="form-control" required></div>
        <div class="col-md-5"><label class="form-label small" for="certificate">File (PDF/JPG/PNG, max 2 MB)</label><input type="file" id="certificate" name="certificate" accept=".pdf,.jpg,.jpeg,.png" class="form-control" required></div>
        <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Upload</button></div>
    </form>
</div></div>
@endsection

@push('scripts')
<script>
(function () {
    const rows = document.getElementById('educationRows');
    let idx = {{ count($educations) }};
    document.getElementById('addEducation').addEventListener('click', () => {
        const clone = rows.querySelector('.edu-row').cloneNode(true);
        clone.querySelectorAll('input, select').forEach(el => {
            el.name = el.name.replace(/educations\[\d+]/, 'educations[' + idx + ']');
            el.value = ''; el.classList.remove('is-invalid');
        });
        rows.appendChild(clone); idx++;
    });
    rows.addEventListener('click', e => {
        const btn = e.target.closest('.remove-edu');
        if (btn && rows.querySelectorAll('.edu-row').length > 1) btn.closest('.edu-row').remove();
    });

    const toggleEmployment = () => {
        const experienced = document.getElementById('exp_experienced').checked;
        document.getElementById('employmentFields').style.display = experienced ? '' : 'none';
        document.getElementById('currentSalaryWrap').style.display = experienced ? '' : 'none';
    };
    document.querySelectorAll('.exp-type').forEach(r => r.addEventListener('change', toggleEmployment));
    toggleEmployment();
})();
</script>
@endpush
