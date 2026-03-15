@extends('layouts.app')

@section('title', __('app.videos_page.title'))

@section('content')
{{-- Sayfa Başlığı --}}
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ __('app.videos_page.title') }}</h1>
            <p class="text-gray-500 text-sm mt-2">{{ __('app.videos_page.subtitle') }}</p>
        </div>
        <div class="w-full md:w-80">
            <form action="{{ route('videos.index') }}" method="GET" id="search-form">
                @foreach(request()->except('q', 'page') as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}"
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-lg focus:ring-brand focus:border-brand sm:text-sm bg-gray-50 focus:bg-white transition-colors"
                        placeholder="{{ __('app.videos_page.search_placeholder') }}">
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Filtreler --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
            {{-- Tip Sekmeleri --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-1 flex-wrap">
                @php
                    $tabs = [
                        ''           => __('app.videos_page.tab_all'),
                        'video'      => __('app.videos_page.tab_video'),
                        'interview'  => __('app.videos_page.tab_interview'),
                        'launch'     => __('app.videos_page.tab_launch'),
                        'culture'    => __('app.videos_page.tab_culture'),
                    ];
                @endphp
                @foreach($tabs as $val => $label)
                @php $active = request('type', '') === $val; @endphp
                <a href="{{ route('videos.index', array_merge(request()->except(['type','page']), $val ? ['type'=>$val] : [])) }}"
                    class="whitespace-nowrap inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-{{ $active ? 'bold' : 'medium' }} {{ $active ? 'bg-brand text-white shadow-sm' : 'bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200' }} transition-colors">
                    {{ $label }}
                </a>
                @endforeach
            </div>

            {{-- Sektör & Şirket Filtresi --}}
            <div class="flex items-center gap-2 ml-auto flex-wrap">
                <form action="{{ route('videos.index') }}" method="GET" class="flex items-center gap-2 flex-wrap">
                    @foreach(request()->except(['sektor','sirket','page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <select name="sektor" onchange="this.form.submit()"
                        class="text-xs border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:ring-brand focus:border-brand text-gray-600">
                        <option value="">{{ __('app.videos_page.all_sectors') }}</option>
                        @foreach($sectors as $sector)
                        <option value="{{ $sector->slug }}" @selected(request('sektor') === $sector->slug)>{{ $sector->name }}</option>
                        @endforeach
                    </select>
                    <select name="sirket" onchange="this.form.submit()"
                        class="text-xs border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 focus:ring-brand focus:border-brand text-gray-600">
                        <option value="">{{ __('app.videos_page.all_companies') }}</option>
                        @foreach($companies as $c)
                        <option value="{{ $c->id }}" @selected(request('sirket') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @if(request()->hasAny(['q','type','sektor','sirket']))
                    <a href="{{ route('videos.index') }}" class="text-xs text-gray-400 hover:text-red-500 transition-colors">✕ {{ __('app.videos_page.clear_filters') }}</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Sonuç Sayısı --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <p class="text-sm text-gray-400">
        {{ str_replace(':count', $videos->total(), __('app.videos_page.found_count')) }}
        @if(request('q'))<span class="font-medium text-gray-600"> {{ str_replace(':q', request('q'), __('app.videos_page.for_query')) }}</span>@endif
    </p>
</div>

{{-- Video Grid --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full flex-grow">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($videos as $video)
        <a href="{{ route('videos.show', $video) }}" class="group block">
            <div class="relative aspect-video bg-gray-200 rounded-2xl overflow-hidden mb-3 shadow border border-gray-100/50">
                @if($video->thumbnail_url)
                    <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title_localized }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gray-900/20 group-hover:bg-gray-900/0 transition-colors"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-12 h-12 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-brand group-hover:text-white transition-all shadow-xl text-gray-900">
                        <svg class="w-5 h-5 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                </div>
                <div class="absolute bottom-2 right-2 bg-gray-900/80 text-white text-[10px] font-bold px-2 py-0.5 rounded">{{ $video->published_at?->diffForHumans() }}</div>
            </div>
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-orange-50 text-brand border border-orange-100">{{ $video->type_label }}</span>
                </div>
                <h3 class="text-sm font-bold text-gray-900 group-hover:text-brand transition-colors line-clamp-2 leading-snug">{{ $video->title_localized }}</h3>
                <p class="mt-1.5 text-xs text-gray-500 font-medium flex items-center gap-1.5">
                    <span class="w-5 h-5 rounded bg-gray-100 flex items-center justify-center text-[10px] font-bold text-gray-600 flex-shrink-0">{{ strtoupper(substr($video->company->name, 0, 1)) }}</span>
                    {{ $video->company->name }}
                </p>
            </div>
        </a>
        @empty
        <div class="col-span-4 text-center text-gray-400 py-20">
            <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            <p class="font-medium">{{ __('app.videos_page.no_results') }}</p>
            @if(request()->hasAny(['q','type','sektor','sirket']))
            <a href="{{ route('videos.index') }}" class="text-sm text-brand mt-2 inline-block">{{ __('app.videos_page.clear_filters') }}</a>
            @endif
        </div>
        @endforelse
    </div>

    @if($videos->hasMorePages())
    <div class="mt-12 text-center">
        <a href="{{ $videos->nextPageUrl() }}" class="inline-flex items-center gap-2 px-8 py-3 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:border-brand hover:text-brand transition-colors shadow-sm">
            {{ __('app.videos_page.load_more') }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </a>
    </div>
    @endif
</div>
@endsection
