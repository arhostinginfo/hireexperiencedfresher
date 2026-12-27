@extends('layouts.portal')

@section('title', 'Edit ' . $company->company_name)

@section('content')
<form method="POST" action="{{ route('admin.companies.update', $company) }}" enctype="multipart/form-data" class="card" novalidate>
    <div class="card-body p-4">
        @csrf @method('PUT')
        @include('company._fields', ['registering' => false])
        <button class="btn btn-primary mt-4 px-5">Save</button>
        <a href="{{ route('admin.companies.show', $company) }}" class="btn btn-link mt-4">Cancel</a>
    </div>
</form>
@endsection
