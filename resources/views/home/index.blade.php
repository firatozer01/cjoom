@extends('layouts.app')

@push('styles')
<style>
.sponsor-track {
    display: flex;
    width: max-content;
    animation: sponsor-scroll 30s linear infinite;
}
.sponsor-track:hover {
    animation-play-state: paused;
}
@keyframes sponsor-scroll {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
}
</style>
@endpush

@section('title', config('app.name'))

@section('content')

{{-- Hero --}}
@php
    $heroBgStyle = '';
    if ($heroBgType === 'image' && $heroBgValue) {
        $heroBgStyle = "background-image:url('" . e($heroBgValue) . "');background-size:cover;background-position:center;";
    }
@endphp
<div class="relative overflow-hidden border-b border-orange-100 {{ $heroBgType === 'image' ? '' : 'bg-orange-50' }}" style="{{ $heroBgStyle }}">

    {{-- Video arka plan --}}
    @if($heroBgType === 'video' && $heroBgValue)
    @php
        preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $heroBgValue, $ytm);
        $ytId = $ytm[1] ?? '';
    @endphp
    @if($ytId)
    <div style="position:absolute;inset:0;overflow:hidden;pointer-events:none;">
        <iframe src="https://www.youtube.com/embed/{{ $ytId }}?autoplay=1&mute=1&loop=1&playlist={{ $ytId }}&controls=0&showinfo=0&rel=0&modestbranding=1&enablejsapi=1"
            style="position:absolute;top:50%;left:50%;width:177.78vh;min-width:100%;height:56.25vw;min-height:100%;transform:translate(-50%,-50%);border:0;pointer-events:none;"
            frameborder="0" allow="autoplay; encrypted-media"></iframe>
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.45);"></div>
    </div>
    @endif
    @endif

    @if($heroBgType === 'image' && $heroBgValue)
    <div class="absolute inset-0 bg-black/30"></div>
    @else
    <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(#f97316 1px, transparent 1px); background-size: 30px 30px;"></div>
    @endif

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 text-center">
        @if($heroBgType !== 'none')
        <h1 class="text-4xl tracking-tight sm:text-5xl md:text-6xl font-extrabold mb-6 text-white" style="text-shadow:0 2px 20px rgba(0,0,0,0.8),0 1px 4px rgba(0,0,0,0.9);">
            <span class="block">{{ $heroTitle1 }}</span>
            <span class="block mt-1" style="color:#f97316;text-shadow:0 2px 20px rgba(0,0,0,0.8);">{{ $heroTitle2 }}</span>
        </h1>
        <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg md:text-xl mb-10 leading-relaxed font-semibold" style="color:#fb923c;text-shadow:0 1px 8px rgba(0,0,0,0.9);">
            {{ $heroDescription }}
        </p>
        @else
        <h1 class="text-4xl tracking-tight sm:text-5xl md:text-6xl font-extrabold mb-6 text-gray-900">
            <span class="block">{{ $heroTitle1 }}</span>
            <span class="block mt-1" style="color:#f97316;">{{ $heroTitle2 }}</span>
        </h1>
        <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg md:text-xl mb-10 leading-relaxed text-gray-500">
            {{ $heroDescription }}
        </p>
        @endif
        <div class="max-w-3xl mx-auto">
            <form action="{{ route('companies.index') }}" method="GET">
                <div class="mt-1 flex rounded-xl shadow-md bg-white p-2 border border-gray-100">
                    <div class="relative flex items-stretch flex-grow">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <input type="text" name="q" class="focus:ring-0 focus:outline-none block w-full rounded-l-md pl-12 sm:text-lg border-transparent py-4 px-4 text-gray-900" placeholder="{{ __('app.home.search_placeholder') }}">
                    </div>
                    <button type="submit" class="-ml-px relative inline-flex items-center space-x-2 px-8 py-4 bg-brand hover:bg-brand-hover text-white font-medium rounded-lg text-sm transition-colors shadow-sm">{{ __('app.home.search_button') }}</button>
                </div>
            </form>
        </div>
        {{-- Filtre Etiketleri --}}
        <div class="mt-8 flex justify-center gap-3 flex-wrap">
            <a href="{{ route('companies.index', ['sektor' => 'teknoloji']) }}" class="inline-flex items-center px-5 py-2 rounded-full text-sm font-medium bg-white text-gray-600 shadow-sm border border-gray-100 hover:border-brand hover:text-brand transition-colors">{{ __('app.home.filter_tech') }}</a>
            <a href="{{ route('companies.index', ['sektor' => 'finans']) }}" class="inline-flex items-center px-5 py-2 rounded-full text-sm font-medium bg-white text-gray-600 shadow-sm border border-gray-100 hover:border-brand hover:text-brand transition-colors">{{ __('app.home.filter_finance') }}</a>
            <a href="{{ route('companies.index', ['sektor' => 'enerji']) }}" class="inline-flex items-center px-5 py-2 rounded-full text-sm font-medium bg-white text-gray-600 shadow-sm border border-gray-100 hover:border-brand hover:text-brand transition-colors">{{ __('app.home.filter_energy') }}</a>
            <a href="{{ route('companies.index', ['sektor' => 'uretim']) }}" class="inline-flex items-center px-5 py-2 rounded-full text-sm font-medium bg-white text-gray-600 shadow-sm border border-gray-100 hover:border-brand hover:text-brand transition-colors">{{ __('app.home.filter_production') }}</a>
            <a href="{{ route('companies.index', ['sektor' => 'girisim']) }}" class="inline-flex items-center px-5 py-2 rounded-full text-sm font-medium bg-white text-gray-600 shadow-sm border border-gray-100 hover:border-brand hover:text-brand transition-colors">{{ __('app.home.filter_startup') }}</a>
        </div>
    </div>
</div>

{{-- Yeni Şirketler --}}
<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex justify-between items-end mb-8">
            <h2 class="text-2xl font-bold text-gray-900 border-b-2 border-brand pb-2 inline-block">{{ __('app.home.new_companies') }}</h2>
            <a href="{{ route('companies.index') }}" class="text-sm font-medium text-brand hover:text-brand-hover">{{ __('app.home.see_all') }} &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($latestCompanies as $company)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow group flex flex-col">
                <div class="h-32 bg-gray-50 flex items-center justify-center p-6 border-b border-gray-50">
                    @if($company->logo_url)
                        <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="max-h-16 object-contain group-hover:scale-105 transition-transform">
                    @else
                        <span class="text-3xl font-black text-gray-300 tracking-widest group-hover:scale-105 transition-transform">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="p-5 flex-grow flex flex-col">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $company->name }}</h3>
                    <p class="text-sm text-gray-500 mb-6 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        {{ $company->city }}{{ $company->sector ? ' (' . $company->sector->name . ')' : '' }}
                    </p>
                    <a href="{{ route('companies.show', $company) }}" class="mt-auto block w-full text-center bg-orange-50 text-brand hover:bg-brand hover:text-white font-medium py-2.5 rounded-lg transition-colors text-sm">{{ __('app.home.view_profile') }}</a>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center text-gray-400 py-10">{{ __('app.home.no_companies') }}</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Son Videolar --}}
<div class="bg-gray-50 border-t border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 border-b-2 border-brand pb-2 inline-block mb-8">{{ __('app.home.latest_videos') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($latestVideos as $video)
            <a href="{{ route('videos.show', $video) }}" class="group block">
                <div class="relative aspect-video bg-gray-200 rounded-2xl overflow-hidden mb-4 shadow border border-gray-100/50">
                    @if($video->thumbnail_url)
                        <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title_localized }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gray-900/20 group-hover:bg-gray-900/0 transition-colors flex items-center justify-center">
                        <div class="w-16 h-16 bg-white/95 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-brand group-hover:text-white transition-all shadow-xl text-gray-900">
                            <svg class="w-8 h-8 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-3 right-3 bg-gray-900/80 text-white text-xs font-semibold px-2 py-1 rounded">{{ $video->published_at?->diffForHumans() }}</div>
                </div>
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-orange-50 text-brand mb-2 border border-orange-100">{{ $video->type_label }}</span>
                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-brand transition-colors line-clamp-2 leading-tight">{{ $video->title_localized }}</h3>
                    <p class="mt-1.5 text-sm text-gray-500 font-medium">{{ $video->company->name }}</p>
                </div>
            </a>
            @empty
            <div class="col-span-3 text-center text-gray-400 py-10">{{ __('app.home.no_videos') }}</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Son Duyurular --}}
<div class="bg-white py-16 border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 border-b-2 border-brand pb-2 inline-block mb-8">{{ __('app.home.latest_announcements') }}</h2>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <ul class="divide-y divide-gray-100">
                @forelse($latestAnnouncements as $ann)
                <li>
                    <a href="{{ route('announcements.show', $ann) }}" class="block p-6 hover:bg-orange-50/20 transition-colors group">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-brand mt-1 flex-shrink-0 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14"/></svg>
                            <div class="ml-4 flex-grow">
                                <h3 class="text-lg font-semibold text-gray-900 group-hover:text-brand transition-colors">{{ $ann->company->name }} — {{ $ann->title_localized }}</h3>
                                @if($ann->description_localized)
                                <p class="mt-1 text-sm text-gray-500 leading-relaxed line-clamp-2">{{ $ann->description_localized }}</p>
                                @endif
                                <p class="mt-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ $ann->published_at?->format('d F Y') }}</p>
                            </div>
                        </div>
                    </a>
                </li>
                @empty
                <li class="p-6 text-center text-gray-400">{{ __('app.home.no_announcements') }}</li>
                @endforelse
            </ul>
            <div class="p-4 bg-gray-50 border-t border-gray-100 text-center rounded-b-xl">
                <a href="{{ route('announcements.index') }}" class="text-sm font-medium text-brand hover:text-brand-hover">{{ __('app.home.all_announcements') }} &rarr;</a>
            </div>
        </div>
    </div>
</div>

{{-- Sponsorlar Slider --}}
@if($sponsors->isNotEmpty())
<div class="bg-white border-t border-gray-100 py-12 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest text-center">{{ __('app.home.sponsors') }}</p>
    </div>
    <div class="relative overflow-hidden">
        <div class="absolute left-0 top-0 bottom-0 w-24 z-10 pointer-events-none" style="background:linear-gradient(to right,#fff,transparent);"></div>
        <div class="absolute right-0 top-0 bottom-0 w-24 z-10 pointer-events-none" style="background:linear-gradient(to left,#fff,transparent);"></div>
        <div class="sponsor-track flex items-center" style="gap:80px;">
            @foreach(array_merge($sponsors->all(), $sponsors->all()) as $sponsor)
            <div class="flex-shrink-0 px-2">
                @if($sponsor->url)
                <a href="{{ $sponsor->url }}" target="_blank" rel="noopener" class="block">
                @endif
                    @if($sponsor->logo_url)
                    <img src="{{ $sponsor->logo_url }}" alt="{{ $sponsor->name }}" class="h-12 object-contain grayscale hover:grayscale-0 transition-all duration-300 opacity-50 hover:opacity-100" style="max-width:150px;">
                    @else
                    <span class="text-base font-bold text-gray-300 hover:text-gray-600 transition-colors whitespace-nowrap">{{ $sponsor->name }}</span>
                    @endif
                @if($sponsor->url)
                </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
