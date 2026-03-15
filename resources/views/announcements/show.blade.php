@extends('layouts.app')

@section('title', $content->title_localized)
@section('description', $content->description_localized)

@section('content')
{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100 py-4">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm text-gray-500 font-medium flex-wrap gap-1">
            <a href="{{ route('home') }}" class="hover:text-brand transition-colors">{{ __('app.announcements.home') }}</a>
            <span class="text-gray-300 mx-1">/</span>
            <a href="{{ route('announcements.index') }}" class="hover:text-brand transition-colors">{{ __('app.announcements.breadcrumb') }}</a>
            <span class="text-gray-300 mx-1">/</span>
            <span class="text-gray-900 font-semibold line-clamp-1">{{ $content->title_localized }}</span>
        </nav>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col lg:flex-row gap-10">

        {{-- Sol: Duyuru Detayı --}}
        <div class="flex-grow min-w-0">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                {{-- Şirket Header --}}
                <div class="bg-orange-50/50 border-b border-orange-100/60 p-6 flex items-center gap-4">
                    <a href="{{ route('companies.show', $content->company) }}" class="flex items-center gap-3 group">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center flex-shrink-0 border border-gray-200 shadow-sm group-hover:border-brand transition-colors">
                            @if($content->company->logo_url)
                                <img src="{{ $content->company->logo_url }}" alt="{{ $content->company->name }}" class="max-w-full max-h-full object-contain p-1">
                            @else
                                <span class="text-xl font-black text-gray-400">{{ strtoupper(substr($content->company->name, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-base font-bold text-gray-900 group-hover:text-brand transition-colors">{{ $content->company->name }}</span>
                                @if($content->company->is_verified)
                                <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400">{{ $content->company->sector?->name }}</span>
                        </div>
                    </a>
                    <div class="ml-auto text-right">
                        <span class="text-xs font-semibold text-gray-400 tracking-wider block">{{ $content->published_at?->format('d M Y') }}</span>
                        <span class="text-xs text-gray-300">{{ $content->published_at?->diffForHumans() }}</span>
                    </div>
                </div>

                {{-- İçerik --}}
                <div class="p-8">
                    <div class="mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gray-100 text-gray-600 mb-4">
                            {{ __('app.announcements.company_ann') }}
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight mb-6">{{ $content->title_localized }}</h1>

                    @if($content->description_localized)
                    <div class="text-gray-700 leading-relaxed text-base prose prose-sm max-w-none">{!! $content->description_localized !!}</div>
                    @endif

                    {{-- Şirket Profil Linki --}}
                    <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-between flex-wrap gap-4">
                        <a href="{{ route('companies.show', $content->company) }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-brand hover:text-brand-hover transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            {{ str_replace(':name', $content->company->name, __('app.announcements.company_profile')) }}
                        </a>
                        <a href="{{ route('announcements.index') }}" class="text-sm text-gray-400 hover:text-gray-600 transition-colors">
                            {{ __('app.announcements.all_announcements') }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bu Şirketten Diğer Duyurular --}}
            @if($related->count())
            <div class="mt-10">
                <h2 class="text-lg font-bold text-gray-900 border-b-2 border-brand pb-2 inline-block mb-6">
                    {{ $content->company->name }}{{ __('app.announcements.other_from_company') }}
                </h2>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <ul class="divide-y divide-gray-100">
                        @foreach($related as $item)
                        <li>
                            <a href="{{ route('announcements.show', $item) }}" class="block p-5 hover:bg-gray-50 transition-colors group">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded bg-gray-50 border border-gray-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-brand transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-gray-900 group-hover:text-brand transition-colors line-clamp-2">{{ $item->title_localized }}</h4>
                                        <span class="text-xs text-gray-400">{{ $item->published_at?->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>

        {{-- Sağ: Son Duyurular --}}
        @if($moreAnnouncements->count())
        <div class="w-full lg:w-72 flex-shrink-0">
            <h2 class="text-base font-bold text-gray-900 border-b-2 border-brand pb-2 inline-block mb-5">{{ __('app.announcements.latest') }}</h2>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <ul class="divide-y divide-gray-100">
                    @foreach($moreAnnouncements as $item)
                    <li>
                        <a href="{{ route('announcements.show', $item) }}" class="block p-4 hover:bg-gray-50 transition-colors group">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-brand font-bold text-xs">{{ $item->company->name }}</span>
                                <span class="text-gray-300 text-xs">•</span>
                                <span class="text-xs text-gray-400">{{ $item->published_at?->format('d M Y') }}</span>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-800 group-hover:text-brand transition-colors line-clamp-2 leading-snug">{{ $item->title_localized }}</h4>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
