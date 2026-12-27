{{-- Company registration / profile fields (Module 2-A). $company is null while registering. --}}
@php $v = fn ($field, $default = null) => old($field, $company?->{$field} ?? $default); @endphp

<h2 class="h5 mb-3 border-bottom pb-2">Company Details</h2>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="company_name">Company name <small class="text-muted fw-normal">(Registered / Trade name)</small></label>
        <input id="company_name" name="company_name" value="{{ $v('company_name') }}" class="form-control @error('company_name') is-invalid @enderror" required>
        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="industry_category_id">Industry <small class="text-muted fw-normal">(Manufacturing category)</small></label>
        <select id="industry_category_id" name="industry_category_id" class="form-select @error('industry_category_id') is-invalid @enderror" required>
            <option value="">Select</option>
            @foreach($industries as $ind)
                <option value="{{ $ind->id }}" @selected($v('industry_category_id') == $ind->id)>{{ $ind->name }}</option>
                @foreach($ind->children as $sub)<option value="{{ $sub->id }}" @selected($v('industry_category_id') == $sub->id)>&nbsp;&nbsp;— {{ $sub->name }}</option>@endforeach
            @endforeach
        </select>
        @error('industry_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="company_type">Company type</label>
        <select id="company_type" name="company_type" class="form-select @error('company_type') is-invalid @enderror" required>
            <option value="">Select</option>
            @foreach(\App\Models\Company::TYPES as $t)<option @selected($v('company_type') === $t)>{{ $t }}</option>@endforeach
        </select>
        @error('company_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="website">Official company website</label>
        <input id="website" name="website" value="{{ $v('website') }}" class="form-control @error('website') is-invalid @enderror" placeholder="https://www.yourcompany.com">
        @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h2 class="h5 mt-4 mb-3 border-bottom pb-2">Location</h2>
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="address">Address</label>
        <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ $v('address') }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="city">City</label>
        <input id="city" name="city" value="{{ $v('city') }}" class="form-control @error('city') is-invalid @enderror" required>
        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="state">State</label>
        <input id="state" name="state" value="{{ $v('state') }}" class="form-control @error('state') is-invalid @enderror" required>
        @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h2 class="h5 mt-4 mb-3 border-bottom pb-2">Contact Person</h2>
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="contact_person">HR / Recruitment Manager</label>
        <input id="contact_person" name="contact_person" value="{{ $v('contact_person') }}" class="form-control @error('contact_person') is-invalid @enderror" required>
        @error('contact_person')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="mobile">Mobile number</label>
        <input id="mobile" name="mobile" value="{{ old('mobile', $company?->contact_mobile) }}" inputmode="numeric" maxlength="10" class="form-control @error('mobile') is-invalid @enderror" required>
        @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="email">Email ID</label>
        <input type="email" id="email" name="email" value="{{ old('email', $company?->contact_email) }}" class="form-control @error('email') is-invalid @enderror" required @if(!$registering) readonly title="Your login email cannot be changed here" @endif>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h2 class="h5 mt-4 mb-3 border-bottom pb-2">Company Profile</h2>
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="profile">Brief company introduction</label>
        <textarea id="profile" name="profile" rows="3" maxlength="2000" class="form-control @error('profile') is-invalid @enderror" required>{{ $v('profile') }}</textarea>
        @error('profile')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @unless($registering)
        <div class="col-12">
            <label class="form-label" for="description">Company description</label>
            <textarea id="description" name="description" rows="6" class="form-control @error('description') is-invalid @enderror">{{ $v('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endunless
    <div class="col-md-6">
        <label class="form-label" for="logo">Company logo <small class="text-muted fw-normal">(JPG/PNG/WEBP, max 1 MB)</small></label>
        <input type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp" class="form-control @error('logo') is-invalid @enderror">
        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if($company?->logoUrl())
        <div class="col-md-6 d-flex align-items-end"><img src="{{ $company->logoUrl() }}" alt="Current logo" class="company-logo lg"></div>
    @endif
</div>
