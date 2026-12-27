{{-- Employee requirement fields (Module 2-C), shared by the company and admin forms --}}
@php $v = fn ($f) => old($f, $job->{$f}); @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="job_title">Job title <small class="text-muted fw-normal">(Designation required)</small></label>
        <input id="job_title" name="job_title" list="designationList" value="{{ $v('job_title') }}" class="form-control @error('job_title') is-invalid @enderror" required>
        <datalist id="designationList">@foreach($designations as $d)<option value="{{ $d }}">@endforeach</datalist>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="department">Department</label>
        <input id="department" name="department" list="departmentList" value="{{ $v('department') }}" class="form-control @error('department') is-invalid @enderror" required>
        <datalist id="departmentList">@foreach(\App\Models\JobRequirement::DEPARTMENTS as $d)<option value="{{ $d }}">@endforeach</datalist>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="qualification_id">Qualification <small class="text-muted fw-normal">(Required education)</small></label>
        <select id="qualification_id" name="qualification_id" class="form-select @error('qualification_id') is-invalid @enderror" required>
            <option value="">Select</option>
            @foreach($qualifications as $q)<option value="{{ $q->id }}" @selected($v('qualification_id') == $q->id)>{{ $q->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="min_experience">Min experience (yrs)</label>
        <input type="number" step="0.5" min="0" max="50" id="min_experience" name="min_experience" value="{{ $v('min_experience') ?? 0 }}" class="form-control @error('min_experience') is-invalid @enderror" required>
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="max_experience">Max experience (yrs)</label>
        <input type="number" step="0.5" min="0" max="50" id="max_experience" name="max_experience" value="{{ $v('max_experience') ?? 0 }}" class="form-control @error('max_experience') is-invalid @enderror" required>
        <div class="form-text">Use 0 – 0 for fresher jobs.</div>
    </div>
    <div class="col-12">
        <label class="form-label" for="skills">Skills <small class="text-muted fw-normal">(Required technical skills, comma separated)</small></label>
        <textarea id="skills" name="skills" rows="2" class="form-control @error('skills') is-invalid @enderror" required>{{ $v('skills') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="industry_experience">Industry experience <small class="text-muted fw-normal">(Preferred manufacturing experience)</small></label>
        <input id="industry_experience" name="industry_experience" value="{{ $v('industry_experience') }}" class="form-control @error('industry_experience') is-invalid @enderror">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="job_location">Job location <small class="text-muted fw-normal">(Plant / Office location)</small></label>
        <input id="job_location" name="job_location" value="{{ $v('job_location') }}" class="form-control @error('job_location') is-invalid @enderror" required>
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="salary_min">Salary from (₹ p.a.) <small class="text-muted fw-normal">optional</small></label>
        <input type="number" min="0" step="1000" id="salary_min" name="salary_min" value="{{ $v('salary_min') }}" class="form-control @error('salary_min') is-invalid @enderror">
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="salary_max">Salary to (₹ p.a.) <small class="text-muted fw-normal">optional</small></label>
        <input type="number" min="0" step="1000" id="salary_max" name="salary_max" value="{{ $v('salary_max') }}" class="form-control @error('salary_max') is-invalid @enderror">
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label" for="vacancies">Vacancies</label>
        <input type="number" min="1" id="vacancies" name="vacancies" value="{{ $v('vacancies') }}" class="form-control @error('vacancies') is-invalid @enderror" required>
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label" for="employment_type">Employment type</label>
        <select id="employment_type" name="employment_type" class="form-select" required>
            @foreach(\App\Models\JobRequirement::EMPLOYMENT_TYPES as $k => $l)<option value="{{ $k }}" @selected($v('employment_type') === $k)>{{ $l }}</option>@endforeach
        </select>
    </div>
    <div class="col-6 col-md-2">
        <label class="form-label" for="status">Status</label>
        <select id="status" name="status" class="form-select" required>
            <option value="active" @selected($v('status') === 'active')>Active</option>
            <option value="closed" @selected($v('status') === 'closed')>Closed</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="job_description">Job description <small class="text-muted fw-normal">(Detailed job responsibilities)</small></label>
        <textarea id="job_description" name="job_description" rows="8" class="form-control @error('job_description') is-invalid @enderror" required>{{ $v('job_description') }}</textarea>
    </div>
</div>
