@extends('layouts.portal')

@section('title', 'Edit: ' . $page->title)

@section('content')
<form method="POST" action="{{ route('admin.pages.update', $page) }}" class="card">
    <div class="card-body p-4">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label" for="title">Title</label><input id="title" name="title" value="{{ old('title', $page->title) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label" for="meta_description">Meta description (SEO)</label><input id="meta_description" name="meta_description" maxlength="255" value="{{ old('meta_description', $page->meta_description) }}" class="form-control"></div>
        <div class="mb-3">
            <label class="form-label" for="content">Content (HTML)</label>
            <textarea id="content" name="content" rows="16" class="form-control font-monospace small">{{ old('content', $page->content) }}</textarea>
            <div class="form-text">Use simple HTML such as &lt;p&gt;, &lt;h3&gt;, &lt;ul&gt;&lt;li&gt;, &lt;strong&gt;.</div>
        </div>
        <button class="btn btn-primary px-5">Save</button>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-link">Cancel</a>
    </div>
</form>
@endsection
