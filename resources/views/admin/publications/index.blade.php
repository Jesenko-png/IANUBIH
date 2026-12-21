@extends('layouts.admin')

@section('title', __('publication_items.admin.index_title'))

@section('content')
<div class="admin-page-heading">
    <div>
        <span class="admin-eyebrow">{{ __('publication_items.admin.eyebrow') }}</span>
        <h1>{{ __('publication_items.admin.index_title') }}</h1>
        <p>{{ __('publication_items.admin.index_intro') }}</p>
    </div>
    @if ($storageReady)
        <a href="{{ route('admin.publications.create') }}" class="admin-button admin-button-primary">{{ __('publication_items.admin.new') }}</a>
    @endif
</div>

@if (! $storageReady)
    <section class="admin-panel admin-empty" aria-labelledby="publications-setup-title">
        <span>01</span>
        <h2 id="publications-setup-title">{{ __('publication_items.admin.storage_title') }}</h2>
        <p>{{ auth()->user()->isSuperAdmin() ? __('publication_items.admin.storage_text_super') : __('publication_items.admin.storage_text_admin') }}</p>
        @if (auth()->user()->isSuperAdmin())
            <form method="POST" action="{{ route('admin.publications.setup') }}">
                @csrf
                <button type="submit" class="admin-button admin-button-primary">{{ __('publication_items.admin.storage_button') }}</button>
            </form>
        @endif
    </section>
@else
    <section class="admin-panel" aria-label="{{ __('publication_items.admin.list_label') }}">
        @if ($publications->isEmpty())
            <div class="admin-empty">
                <span>01</span>
                <h2>{{ __('publication_items.admin.empty_title') }}</h2>
                <p>{{ __('publication_items.admin.empty_text') }}</p>
                <a href="{{ route('admin.publications.create') }}" class="admin-button admin-button-primary">{{ __('publication_items.admin.add_first') }}</a>
            </div>
        @else
            <div class="admin-news-list">
                @foreach ($publications as $publication)
                    @php
                        $isScheduled = $publication->status === 'published' && $publication->published_at?->isFuture();
                    @endphp
                    <article class="admin-news-row">
                        @if ($publication->cover_image_path)
                            <img src="{{ Storage::disk('public')->url($publication->cover_image_path) }}" alt="">
                        @else
                            <div class="admin-publication-placeholder">PDF</div>
                        @endif
                        <div class="admin-news-copy">
                            <div class="admin-news-meta">
                                <span @class([
                                    'status-badge',
                                    'status-published' => $publication->isPublished(),
                                    'status-scheduled' => $isScheduled,
                                    'status-draft' => ! $publication->isPublished() && ! $isScheduled,
                                ])>
                                    {{ $publication->isPublished() ? __('publication_items.admin.status_published') : ($isScheduled ? __('publication_items.admin.status_scheduled') : __('publication_items.admin.status_draft')) }}
                                </span>
                                <span>{{ __('publication_items.admin.categories.'.$publication->category) }}</span>
                                @if ($publication->publication_year)<span>{{ $publication->publication_year }}</span>@endif
                            </div>
                            <h2>{{ $publication->localized('title') }}</h2>
                            @if ($publication->localized('description'))<p>{{ $publication->localized('description') }}</p>@endif
                            <small>{{ __('publication_items.admin.last_updated', ['date' => $publication->updated_at->format('d.m.Y. H:i')]) }}</small>
                        </div>
                        <div class="admin-news-actions">
                            @if ($publication->isPublished())
                                <a href="{{ route('publications.topic', ['locale' => app()->getLocale(), 'topic' => $publication->category]) }}" target="_blank" rel="noopener" class="admin-button admin-button-secondary">{{ __('publication_items.admin.view') }}</a>
                            @endif
                            <a href="{{ route('admin.publications.edit', $publication) }}" class="admin-button admin-button-secondary">{{ __('publication_items.admin.edit') }}</a>
                            <form method="POST" action="{{ route('admin.publications.destroy', $publication) }}" onsubmit="return confirm(@js(__('publication_items.admin.delete_confirm')))" >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-button admin-button-danger">{{ __('publication_items.admin.delete') }}</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($publications->hasPages())
                <nav class="admin-pagination" aria-label="{{ __('publication_items.admin.pages') }}">
                    @if ($publications->onFirstPage())<span>{{ __('admin.common.previous') }}</span>@else<a href="{{ $publications->previousPageUrl() }}">{{ __('admin.common.previous') }}</a>@endif
                    <strong>{{ $publications->currentPage() }} / {{ $publications->lastPage() }}</strong>
                    @if ($publications->hasMorePages())<a href="{{ $publications->nextPageUrl() }}">{{ __('admin.common.next') }}</a>@else<span>{{ __('admin.common.next') }}</span>@endif
                </nav>
            @endif
        @endif
    </section>
@endif
@endsection
