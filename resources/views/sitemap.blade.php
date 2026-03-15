<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset
    xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
    xmlns:xhtml="http://www.w3.org/1999/xhtml"
    xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">

    {{-- ============================================================ --}}
    {{-- ANA SAYFA --}}
    {{-- ============================================================ --}}
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ url('/') }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ url('/') }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ url('/') }}"/>
    </url>

    {{-- ============================================================ --}}
    {{-- STATİK SAYFALAR — index (TR + EN alias) --}}
    {{-- ============================================================ --}}

    {{-- Şirketler --}}
    <url>
        <loc>{{ route('companies.index') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('companies.index') }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('companies.index.en') }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('companies.index') }}"/>
    </url>
    <url>
        <loc>{{ route('companies.index.en') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('companies.index') }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('companies.index.en') }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('companies.index') }}"/>
    </url>

    {{-- Videolar --}}
    <url>
        <loc>{{ route('videos.index') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('videos.index') }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('videos.index.en') }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('videos.index') }}"/>
    </url>
    <url>
        <loc>{{ route('videos.index.en') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('videos.index') }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('videos.index.en') }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('videos.index') }}"/>
    </url>

    {{-- Duyurular --}}
    <url>
        <loc>{{ route('announcements.index') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('announcements.index') }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('announcements.index.en') }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('announcements.index') }}"/>
    </url>
    <url>
        <loc>{{ route('announcements.index.en') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('announcements.index') }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('announcements.index.en') }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('announcements.index') }}"/>
    </url>

    {{-- ============================================================ --}}
    {{-- ŞİRKET SAYFALARI --}}
    {{-- ============================================================ --}}
    @foreach($companies as $company)
    <url>
        <loc>{{ route('companies.show', $company->slug) }}</loc>
        <lastmod>{{ $company->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('companies.show', $company->slug) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('companies.show.en', $company->slug) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('companies.show', $company->slug) }}"/>
    </url>
    <url>
        <loc>{{ route('companies.show.en', $company->slug) }}</loc>
        <lastmod>{{ $company->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('companies.show', $company->slug) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('companies.show.en', $company->slug) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('companies.show', $company->slug) }}"/>
    </url>
    @endforeach

    {{-- ============================================================ --}}
    {{-- VİDEO SAYFALARI --}}
    {{-- ============================================================ --}}
    @foreach($videos as $video)
    <url>
        <loc>{{ route('videos.show', $video->id) }}</loc>
        <lastmod>{{ ($video->published_at ?? $video->updated_at)->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('videos.show', $video->id) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('videos.show.en', $video->id) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('videos.show', $video->id) }}"/>
    </url>
    <url>
        <loc>{{ route('videos.show.en', $video->id) }}</loc>
        <lastmod>{{ ($video->published_at ?? $video->updated_at)->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('videos.show', $video->id) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('videos.show.en', $video->id) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('videos.show', $video->id) }}"/>
    </url>
    @endforeach

    {{-- ============================================================ --}}
    {{-- DUYURU SAYFALARI --}}
    {{-- ============================================================ --}}
    @foreach($announcements as $ann)
    <url>
        <loc>{{ route('announcements.show', $ann->id) }}</loc>
        <lastmod>{{ ($ann->published_at ?? $ann->updated_at)->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('announcements.show', $ann->id) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('announcements.show.en', $ann->id) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('announcements.show', $ann->id) }}"/>
    </url>
    <url>
        <loc>{{ route('announcements.show.en', $ann->id) }}</loc>
        <lastmod>{{ ($ann->published_at ?? $ann->updated_at)->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
        <xhtml:link rel="alternate" hreflang="tr" href="{{ route('announcements.show', $ann->id) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('announcements.show.en', $ann->id) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('announcements.show', $ann->id) }}"/>
    </url>
    @endforeach

</urlset>
