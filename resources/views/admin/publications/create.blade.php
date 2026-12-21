@extends('layouts.admin')

@section('title', __('publication_items.admin.create_title'))

@section('content')
<div class="admin-page-heading admin-page-heading-compact">
    <div>
        <a href="{{ route('admin.publications.index') }}" class="admin-back-link">← {{ __('publication_items.admin.back') }}</a>
        <h1>{{ __('publication_items.admin.create_title') }}</h1>
        <p>{{ __('publication_items.admin.create_intro') }}</p>
    </div>
</div>

<form method="POST" action="{{ route('admin.publications.store') }}" enctype="multipart/form-data" class="admin-form news-editor-form">
    @csrf
    @include('admin.publications.partials.form')
</form>
@endsection
