@extends('layouts.admin')

@section('title', __('publication_items.admin.edit_title'))

@section('content')
<div class="admin-page-heading admin-page-heading-compact">
    <div>
        <a href="{{ route('admin.publications.index') }}" class="admin-back-link">← {{ __('publication_items.admin.back') }}</a>
        <h1>{{ __('publication_items.admin.edit_title') }}</h1>
        <p>{{ __('publication_items.admin.edit_intro') }}</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.publications.update', $publication) }}" enctype="multipart/form-data" class="admin-form news-editor-form">
    @csrf
    @method('PUT')
    @include('admin.publications.partials.form')
</form>
@endsection
