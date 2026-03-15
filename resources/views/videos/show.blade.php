@extends('layouts.app')

@section('title', $content->title_localized)
@section('description', $content->description_localized)

@section('content')
{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100 py-4">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm text-gray-500 font-medium flex-wrap gap-1">
            <a href="{{ route('home') }}" class="hover:text-brand transition-colors">{{ __('app.videos.home') }}</a>
            <span class="text-gray-300 mx-1">/</span>
            <a href="{{ route('videos.index') }}" class="hover:text-brand transition-colors">{{ __('app.videos.breadcrumb') }}</a>
            <span class="text-gray-300 mx-1">/</span>
            <span class="text-gray-900 font-semibold line-clamp-1">{{ $content->title_localized }}</span>
        </nav>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col lg:flex-row gap-10">

        {{-- Sol: Video Player + Detay --}}
        <div class="flex-grow min-w-0">

            {{-- Video Player --}}
            @php
                $ytId    = null;
                $vimeoId = null;
                if ($content->video_url) {
                    if (preg_match('/(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $content->video_url, $m)) {
                        $ytId = $m[1];
                    } elseif (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $content->video_url, $m)) {
                        $vimeoId = $m[1];
                    }
                }
            @endphp

            @if($ytId)
            <div class="aspect-video w-full rounded-2xl overflow-hidden shadow-xl border border-gray-200 mb-8 relative bg-black">
                <div id="yt-player" class="absolute inset-0"></div>
                <div id="yt-fallback" class="hidden absolute inset-0 bg-gray-900 flex flex-col items-center justify-center gap-5 p-6">
                    <div class="w-20 h-20 bg-red-500/20 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <p class="text-white font-semibold text-base mb-1">{{ __('app.videos.embed_blocked') }}</p>
                        <p class="text-white/50 text-sm">{{ __('app.videos.embed_blocked_reason') }}</p>
                    </div>
                    <a href="https://www.youtube.com/watch?v={{ $ytId }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-xl transition-colors text-sm shadow-lg">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        {{ __('app.videos.watch_on_youtube') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>
            @elseif($vimeoId)
            <div class="aspect-video w-full rounded-2xl overflow-hidden shadow-xl border border-gray-200 bg-black mb-8">
                <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}?color=f97316&byline=0&portrait=0"
                    class="w-full h-full" frameborder="0"
                    allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
            </div>
            @elseif($content->thumbnail_url)
            <div class="aspect-video w-full rounded-2xl overflow-hidden shadow-xl border border-gray-200 mb-8 relative">
                <img src="{{ $content->thumbnail_url }}" alt="{{ $content->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                    <span class="text-white text-sm font-medium bg-black/60 px-4 py-2 rounded-lg">Video URL girilmemiş</span>
                </div>
            </div>
            @endif

            {{-- Başlık + Meta --}}
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-3 flex-wrap">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-50 text-brand border border-orange-100">
                        {{ $content->type_label }}
                    </span>
                    <span class="text-sm text-gray-400">{{ $content->published_at?->format('d F Y') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight mb-4">{{ $content->title_localized }}</h1>

                {{-- Şirket Bilgisi --}}
                <a href="{{ route('companies.show', $content->company) }}" class="inline-flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0 border border-gray-200 group-hover:border-brand transition-colors">
                        @if($content->company->logo_url)
                            <img src="{{ $content->company->logo_url }}" alt="{{ $content->company->name }}" class="max-w-full max-h-full object-contain p-1">
                        @else
                            <span class="text-sm font-black text-gray-400">{{ strtoupper(substr($content->company->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-sm font-bold text-gray-900 group-hover:text-brand transition-colors">{{ $content->company->name }}</span>
                            @if($content->company->is_verified)
                            <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        @if($content->company->sector)
                        <span class="text-xs text-gray-400">{{ $content->company->sector->name }}</span>
                        @endif
                    </div>
                </a>
            </div>

            {{-- Paylaş Butonları --}}
            @php $shareUrl = urlencode(request()->url()); $shareTitle = urlencode($content->title); @endphp
            <div class="flex items-center gap-2 mb-8 flex-wrap">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mr-1">{{ __('app.videos.share') }}</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                   target="_blank" rel="noopener"
                   style="background:#1877F2;"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white transition-opacity hover:opacity-90 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                   target="_blank" rel="noopener"
                   style="background:#000;"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white transition-opacity hover:opacity-90 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    X (Twitter)
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
                   target="_blank" rel="noopener"
                   style="background:#0A66C2;"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white transition-opacity hover:opacity-90 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    LinkedIn
                </a>
                @php $copyLabel = __('app.videos.copy_link'); $copiedLabel = __('app.videos.copied'); @endphp
                <button onclick="navigator.clipboard.writeText(window.location.href).then(()=>{ this.textContent='{{ $copiedLabel }}'; setTimeout(()=>{ this.textContent='{{ $copyLabel }}'; },2000) })"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors">
                    {{ $copyLabel }}
                </button>
            </div>

            {{-- Açıklama --}}
            @if($content->description)
            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 mb-8">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">{{ __('app.videos.about') }}</h3>
                <div class="text-gray-700 leading-relaxed prose prose-sm max-w-none">{!! $content->description_localized !!}</div>
            </div>
            @endif

        </div>

        {{-- Sağ Sidebar: Bu Şirketin Diğer Videoları --}}
        <div class="w-full lg:w-72 flex-shrink-0">
            {{-- Şirket Kartı --}}
            <a href="{{ route('companies.show', $content->company) }}" class="flex items-center gap-3 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:border-brand transition-colors mb-5 group">
                <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0 border border-gray-200 group-hover:border-brand transition-colors">
                    @if($content->company->logo_url)
                        <img src="{{ $content->company->logo_url }}" alt="{{ $content->company->name }}" class="max-w-full max-h-full object-contain p-1">
                    @else
                        <span class="text-lg font-black text-gray-400">{{ strtoupper(substr($content->company->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-gray-900 group-hover:text-brand transition-colors truncate">{{ $content->company->name }}</p>
                    <p class="text-xs text-gray-400">{{ $content->company->sector?->name }}</p>
                </div>
            </a>

            <h2 class="text-sm font-bold text-gray-900 border-b-2 border-brand pb-2 inline-block mb-4">
                {{ __('app.videos.other_from_company') }}
            </h2>

            @if($related->count())
            <div class="space-y-4">
                @foreach($related as $item)
                <a href="{{ route('videos.show', $item) }}" class="group flex gap-3">
                    <div class="relative w-28 flex-shrink-0 aspect-video bg-gray-100 rounded-lg overflow-hidden">
                        @if($item->thumbnail_url)
                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                            <div class="w-6 h-6 bg-white/90 rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-brand bg-orange-50 px-1.5 py-0.5 rounded">{{ $item->type_label }}</span>
                        <h4 class="text-sm font-bold text-gray-900 group-hover:text-brand transition-colors line-clamp-2 leading-snug mt-1">{{ $item->title_localized }}</h4>
                        <span class="text-xs text-gray-400">{{ $item->published_at?->diffForHumans() }}</span>
                    </div>
                </a>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400 py-2">{{ __('app.videos.no_more') }}</p>
            @endif

            <a href="{{ route('videos.index', ['sirket' => $content->company_id]) }}" class="inline-block mt-4 text-xs font-semibold text-brand hover:text-brand-hover transition-colors">
                {{ __('app.videos.all_videos') }}
            </a>
        </div>

    </div>
</div>

{{-- Benzer Videolar (sayfanın altı, tam genişlik) --}}
@if($moreSameType->count())
<div class="border-t border-gray-100 mt-4 py-12 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl font-extrabold text-gray-900 mb-6">
            {{ str_replace(':type', $content->type_label, __('app.videos.similar')) }}
            <span class="text-sm font-normal text-gray-400 ml-2">{{ __('app.videos.from_other_companies') }}</span>
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($moreSameType as $item)
            <a href="{{ route('videos.show', $item) }}" class="group">
                <div class="relative aspect-video bg-gray-100 rounded-xl overflow-hidden mb-2 border border-gray-100 shadow-sm">
                    @if($item->thumbnail_url)
                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-200">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors flex items-center justify-center">
                        <div class="w-8 h-8 bg-white/90 rounded-full flex items-center justify-center shadow group-hover:scale-110 transition-transform">
                            <svg class="w-4 h-4 ml-0.5 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                </div>
                <h4 class="text-xs font-bold text-gray-900 group-hover:text-brand transition-colors line-clamp-2 leading-snug">{{ $item->title_localized }}</h4>
                <p class="text-[11px] text-gray-400 mt-0.5 truncate">{{ $item->company->name }}</p>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection

@if(isset($ytId) && $ytId)
@push('scripts')
<script>
window._ytVidId = '{{ $ytId }}';
window.onYouTubeIframeAPIReady = function() {
    new YT.Player('yt-player', {
        height: '100%', width: '100%',
        videoId: window._ytVidId,
        playerVars: { rel: 0, modestbranding: 1, color: 'white' },
        events: {
            onReady: function(e) {
                var iframe = e.target.getIframe();
                iframe.style.width = '100%';
                iframe.style.height = '100%';
            },
            onError: function(e) {
                // 101 & 150: owner does not allow embedding
                var fallback = document.getElementById('yt-fallback');
                var player = document.getElementById('yt-player');
                if (fallback && player) {
                    fallback.classList.remove('hidden');
                    player.style.display = 'none';
                }
            }
        }
    });
};
</script>
<script src="https://www.youtube.com/iframe_api"></script>
@endpush
@endif
