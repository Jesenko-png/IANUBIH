@extends('layouts.app')

@section('title', $title.' | IASABIH')
@section('description', $title.' | IASABIH')

@section('content')
@php
    $overviewRoutes = [
        'academy' => 'about',
        'members' => 'people',
        'organization' => 'organization',
        'publications' => 'publications',
        'cooperation' => 'cooperation',
        'awards' => 'awards',
    ];
    $overviewRoute = $overviewRoutes[$section];
    $isOverview = $topic === 'overview' && $item === null;
    $isOrganizationOverview = $section === 'organization' && $isOverview;
    $isPresidency = $section === 'organization' && $topic === 'presidency' && $item === null;
    $isPublicationCatalog = $section === 'publications' && in_array($topic, ['sar', 'publishing'], true) && $item === null;
@endphp

<section @class(['inner-hero', 'academy-section-hero', 'has-video' => $isOrganizationOverview]) aria-labelledby="page-title">
    @if ($isOrganizationOverview)
        @include('partials.hero-video', ['file' => 'organizacija-web.mp4', 'poster' => 'f-web.jpg'])
    @endif
    <div class="inner-hero-shade"></div>
    <div class="container inner-hero-content">
        <div class="row">
            <div class="col-md-9">
                <span class="section-eyebrow section-eyebrow-light">{{ __('sections.groups.'.$section) }}</span>
                <h1 id="page-title">{{ $title }}</h1>
                <nav class="breadcrumbs" aria-label="{{ __('sections.breadcrumb') }}">
                    <a href="{{ route('home', ['locale' => app()->getLocale()]) }}">{{ __('navigation.home') }}</a>
                    <span aria-hidden="true">/</span>
                    @unless ($isOverview)
                        <a href="{{ route($overviewRoute, ['locale' => app()->getLocale()]) }}">{{ __('sections.groups.'.$section) }}</a>
                        <span aria-hidden="true">/</span>
                    @endunless
                    <span aria-current="page">{{ $title }}</span>
                </nav>
            </div>
        </div>
    </div>
</section>

<section class="iasabih-section academy-section-body">
    <div class="container">
        @if ($section === 'academy' && filled($academyContent['body'] ?? null))
            <div class="member-profile-biography" style="white-space: pre-line; overflow-wrap: anywhere">{{ $academyContent['body'] }}</div>
        @elseif ($isPublicationCatalog)
            <div class="publication-catalog-heading">
                <span class="section-eyebrow">{{ __('publication_items.public.eyebrow') }}</span>
                <h2>{{ $title }}</h2>
                <p>{{ __('publication_items.public.'.$topic.'_intro') }}</p>
            </div>

            <div class="publication-catalog">
                @forelse ($publications as $publication)
                    <article class="publication-catalog-card">
                        @if ($publication->cover_image_path)
                            <img class="publication-catalog-cover" src="{{ Storage::disk('public')->url($publication->cover_image_path) }}" alt="">
                        @else
                            <div class="publication-catalog-cover publication-catalog-cover-placeholder" aria-hidden="true">
                                <i class="fa fa-file-pdf-o"></i>
                            </div>
                        @endif
                        <div class="publication-catalog-copy">
                            <div class="publication-catalog-meta">
                                @if ($publication->publication_year)<span>{{ $publication->publication_year }}</span>@endif
                                @if ($publication->volume)<span>{{ __('publication_items.public.volume') }} {{ $publication->volume }}</span>@endif
                                @if ($publication->issue)<span>{{ __('publication_items.public.issue') }} {{ $publication->issue }}</span>@endif
                            </div>
                            <h3>{{ $publication->localized('title') }}</h3>
                            @if ($publication->localized('author'))
                                <p class="publication-catalog-author">{{ $publication->localized('author') }}</p>
                            @endif
                            @if ($publication->localized('description'))
                                <p>{{ $publication->localized('description') }}</p>
                            @endif
                            @if ($publication->documentUrl())
                                <a class="btn btn-iasabih-primary" href="{{ $publication->documentUrl() }}" target="_blank" rel="noopener">
                                    {{ $publication->pdf_path ? __('publication_items.public.open_pdf') : __('publication_items.public.open_link') }}
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="publication-catalog-empty">
                        <i class="fa fa-book" aria-hidden="true"></i>
                        <h3>{{ __('publication_items.public.empty_title') }}</h3>
                        <p>{{ __('publication_items.public.empty_text') }}</p>
                    </div>
                @endforelse
            </div>
        @elseif ($isOrganizationOverview)
            @if (filled($organizationContent['body'] ?? null))
                <div class="organization-page-copy">{{ $organizationContent['body'] }}</div>
            @endif
            <div class="academy-section-grid">
                @foreach ($organizationLinks as $link)
                    <a class="academy-section-card" href="{{ route('organization.topic', ['locale' => app()->getLocale(), 'topic' => $link['topic']]) }}">
                        <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2>{{ $link['title'] }}</h2>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        @elseif ($isPresidency)
            @php($president = $organizationContent)
            <div class="member-profile-layout">
                <aside class="member-profile-aside">
                    <div class="member-profile-image">
                        @if (filled($president['image_path'] ?? null))
                            <img src="{{ Storage::disk('public')->url($president['image_path']) }}" alt="{{ $president['image_alt'] }}">
                        @else
                            <i class="fa fa-user" aria-hidden="true"></i>
                        @endif
                    </div>
                </aside>
                <div class="member-profile-main">
                    <span class="content-tag">{{ $president['role'] }}</span>
                    <h2>{{ $president['name'] }}</h2>
                    <p class="member-profile-position">{{ $president['position'] }}</p>
                    <dl class="member-profile-facts">
                        <div><dt>{{ __('members.public.field') }}</dt><dd>{{ $president['field'] }}</dd></div>
                        <div><dt>{{ __('members.public.institution') }}</dt><dd>{{ $president['institution'] }}</dd></div>
                        <div><dt>{{ __('members.public.country') }}</dt><dd>{{ $president['country'] }}</dd></div>
                    </dl>
                    <div class="member-profile-biography">
                        <h3>{{ __('members.public.about_member') }}</h3>
                        <p>{{ $president['bio'] }}</p>
                    </div>
                </div>
            </div>
        @elseif ($section === 'organization' && $item === null && count($organizationLinks))
            @if (filled($organizationContent['body'] ?? null))
                <div class="organization-page-copy">{{ $organizationContent['body'] }}</div>
            @endif
            <div class="academy-section-grid">
                @foreach ($organizationLinks as $link)
                    <a class="academy-section-card" href="{{ route('organization.topic', ['locale' => app()->getLocale(), 'topic' => $link['topic'], 'item' => $link['item']]) }}">
                        <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2>{{ $link['title'] }}</h2>
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        @elseif ($section === 'organization' && filled($organizationContent['body'] ?? null))
            <div class="organization-page-copy">{{ $organizationContent['body'] }}</div>
        @else
            <div class="academy-section-pending">
                <span class="section-eyebrow">{{ __('sections.status') }}</span>
                @unless ($isOverview)
                    <a href="{{ route($overviewRoute, ['locale' => app()->getLocale()]) }}" class="text-link">← {{ __('sections.back') }}</a>
                @endunless
            </div>
        @endif
    </div>
</section>
@endsection
