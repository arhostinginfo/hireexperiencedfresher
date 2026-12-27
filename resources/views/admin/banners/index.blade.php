@extends('layouts.portal')

@section('title', 'Banners')

@section('subtitle', 'Promotional banners shown on the home page.')
@section('actions')<a href="{{ route('admin.banners.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add banner</a>@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Image</th><th>Title</th><th>Link</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($banners as $b)
                <tr>
                    <td>@if($b->image_path)<img src="{{ asset('storage/' . $b->image_path) }}" alt="" style="width:120px;height:50px;object-fit:cover">@else <span class="text-muted small">None</span>@endif</td>
                    <td class="fw-semibold">{{ $b->title }}<div class="small text-muted fw-normal">{{ $b->subtitle }}</div></td>
                    <td class="small">{{ $b->link_url }}</td>
                    <td>{{ $b->sort_order }}</td>
                    <td><span class="{{ $b->is_active ? 'badge-soft-green' : 'badge-soft-red' }}">{{ $b->is_active ? 'Active' : 'Hidden' }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.banners.edit', $b) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.banners.destroy', $b) }}" class="d-inline" data-confirm="Delete this banner?" data-confirm-button="Delete">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No banners.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
