@extends('layouts.portal')

@section('title', $banner->exists ? 'Edit Banner' : 'Add Banner')
@section('subtitle', 'Banner image, text and link shown on the home page.')

@section('content')
<form method="POST" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" enctype="multipart/form-data" class="card" style="max-width:760px">
    <div class="card-body p-4">
        @csrf @if($banner->exists) @method('PUT') @endif
        <div class="mb-3"><label class="form-label" for="title">Title</label><input id="title" name="title" value="{{ old('title', $banner->title) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label" for="subtitle">Subtitle</label><input id="subtitle" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="form-control"></div>
        <div class="mb-3"><label class="form-label" for="link_url">Link URL</label><input id="link_url" name="link_url" value="{{ old('link_url', $banner->link_url) }}" class="form-control" placeholder="/company/register or https://..."></div>
        <div class="row g-3 mb-3">
            <div class="col-md-8"><label class="form-label" for="image">Background image (JPG/PNG/WEBP, max 2 MB)</label><input type="file" id="image" name="image" accept="image/*" class="form-control"></div>
            <div class="col-md-4"><label class="form-label" for="sort_order">Sort order</label><input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}" class="form-control"></div>
        </div>
        @if($banner->image_path)<img src="{{ asset('storage/' . $banner->image_path) }}" alt="" class="mb-3" style="max-width:100%;max-height:140px">@endif
        <div class="form-check form-switch mb-4"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $banner->is_active))><label class="form-check-label" for="is_active">Show on home page</label></div>
        <button class="btn btn-primary px-5">Save</button>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
