@if($company->logoUrl())
    <img src="{{ $company->logoUrl() }}" alt="{{ $company->company_name }} logo" class="company-logo {{ $size ?? '' }}" loading="lazy">
@else
    <span class="company-logo {{ $size ?? '' }}" aria-hidden="true">{{ $company->initials() }}</span>
@endif
