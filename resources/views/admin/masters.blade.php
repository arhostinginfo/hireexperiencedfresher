@extends('layouts.portal')

@section('title', $label . ' Master')
@section('subtitle', 'Options offered in candidate and job forms.')

@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <ul class="list-group list-group-flush">
                @forelse($items as $item)
                    <li class="list-group-item d-flex flex-wrap gap-2 align-items-center">
                        <form method="POST" action="{{ route('admin.masters.update', [$type, $item->id]) }}" class="d-flex flex-grow-1 gap-2 align-items-center">
                            @csrf @method('PUT')
                            <input name="name" value="{{ $item->name }}" class="form-control form-control-sm" aria-label="Name">
                            <div class="form-check form-switch m-0" title="Active"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($item->is_active) aria-label="Active"></div>
                            <button class="btn btn-sm btn-light" title="Save"><i class="bi bi-check2"></i></button>
                        </form>
                        <form method="POST" action="{{ route('admin.masters.destroy', [$type, $item->id]) }}" data-confirm="Delete {{ $item->name }}? This cannot be undone." data-confirm-button="Delete">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="bi bi-trash"></i></button></form>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No entries yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card"><div class="card-body">
            <h2 class="h6 mb-3">Add {{ strtolower($label) }}</h2>
            <form method="POST" action="{{ route('admin.masters.store', $type) }}">
                @csrf
                <input name="name" class="form-control mb-2" required aria-label="Name">
                <button class="btn btn-primary btn-sm">Add</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
