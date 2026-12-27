@extends('layouts.portal')

@section('title', 'Site Settings')
@section('subtitle', 'Contact details and general settings used across the website.')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="card" style="max-width:760px">
    <div class="card-body p-4">
        @csrf @method('PUT')
        @foreach($keys as $key => $label)
            <div class="mb-3">
                <label class="form-label" for="{{ $key }}">{{ $label }}</label>
                @if($key === 'hero_subtitle' || $key === 'contact_address')
                    <textarea id="{{ $key }}" name="{{ $key }}" rows="2" class="form-control">{{ old($key, $values[$key]) }}</textarea>
                @else
                    <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key]) }}" class="form-control">
                @endif
            </div>
        @endforeach
        <button class="btn btn-primary px-5">Save settings</button>
    </div>
</form>
@endsection
