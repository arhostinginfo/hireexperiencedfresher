@extends('layouts.portal')

@section('title', 'Industry Categories & Subcategories')
@section('subtitle', 'The manufacturing industries used across the portal.')

@section('content')
<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Category</th><th>Order</th><th>Companies</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    @foreach($categories as $cat)
                        @foreach(collect([$cat])->merge($cat->children) as $row)
                            <tr>
                                <td colspan="5" class="p-0">
                                    <form method="POST" action="{{ route('admin.categories.update', $row) }}" class="d-flex flex-wrap align-items-center gap-2 px-2 py-2">
                                        @csrf @method('PUT')
                                        <div class="flex-grow-1 d-flex align-items-center gap-2" style="min-width:220px">
                                            @if($row->parent_id)<i class="bi bi-arrow-return-right text-muted ms-3"></i>@endif
                                            <input name="name" value="{{ $row->name }}" class="form-control form-control-sm {{ $row->parent_id ? '' : 'fw-semibold' }}" aria-label="Name">
                                            @if($row->parent_id)<input type="hidden" name="parent_id" value="{{ $row->parent_id }}">@endif
                                        </div>
                                        <input type="number" name="sort_order" value="{{ $row->sort_order }}" class="form-control form-control-sm" style="width:80px" aria-label="Sort order">
                                        <span class="small text-muted" style="width:70px">{{ $row->companies_count }} co.</span>
                                        <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($row->is_active) aria-label="Active"></div>
                                        <button class="btn btn-sm btn-light" title="Save"><i class="bi bi-check2"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <p class="small text-muted mt-2">To delete a category that has no companies, use the form on the right.</p>
    </div>
    <div class="col-xl-4">
        <div class="card mb-3"><div class="card-body">
            <h2 class="h6 mb-3">Add category / subcategory</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-2"><label class="form-label small" for="name">Name</label><input id="name" name="name" class="form-control" required></div>
                <div class="mb-2">
                    <label class="form-label small" for="parent_id">Parent category</label>
                    <select id="parent_id" name="parent_id" class="form-select">
                        <option value="">— None (top-level category) —</option>
                        @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
                    </select>
                </div>
                <div class="mb-2"><label class="form-label small" for="sort_order">Sort order</label><input type="number" id="sort_order" name="sort_order" value="0" class="form-control"></div>
                <input type="hidden" name="is_active" value="1">
                <button class="btn btn-primary btn-sm">Add</button>
            </form>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="h6 mb-3">Delete category</h2>
            <form method="POST" id="deleteCat" onsubmit="this.action = '{{ url('admin/categories') }}/' + this.cat.value;" data-confirm="Delete the selected category? This cannot be undone." data-confirm-button="Delete">
                @csrf @method('DELETE')
                <select name="cat" class="form-select mb-2" aria-label="Category to delete">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @foreach($cat->children as $sub)<option value="{{ $sub->id }}">&nbsp;&nbsp;— {{ $sub->name }}</option>@endforeach
                    @endforeach
                </select>
                <button class="btn btn-outline-danger btn-sm">Delete</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
