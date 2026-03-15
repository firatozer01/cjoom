@extends('layouts.app')

@section('title', __('app.announcements.title'))

@section('content')
{{-- Sayfa Başlığı --}}
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ __('app.announcements.title') }}</h1>
            <p class="text-gray-500 text-sm mt-2">{{ __('app.announcements.subtitle') }}</p>
        </div>
        <div class="w-full md:w-80">
            <form action="{{ route('announcements.index') }}" method="GET">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}"
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-lg focus:ring-brand focus:border-brand sm:text-sm bg-gray-50 focus:bg-white transition-colors"
                        placeholder="{{ __('app.announcements.search_placeholder') }}">
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Duyuru Listesi --}}
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full flex-grow">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <ul class="divide-y divide-gray-100">
            @forelse($announcements as $ann)
            <li>
                <a href="{{ route('announcements.show', $ann) }}" class="block p-6 hover:bg-gray-50 transition-colors group">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded bg-gray-50 border border-gray-100 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-gray-400 group-hover:text-brand transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14"/>
                            </svg>
                        </div>
                        <div class="flex-grow">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-brand font-bold text-sm">{{ $ann->company->name }}</span>
                                <span class="text-gray-300">•</span>
                                <span class="text-xs font-semibold text-gray-400 tracking-wider">{{ $ann->published_at?->format('d M Y') }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 group-hover:text-brand transition-colors mb-2">{{ $ann->title_localized }}</h3>
                            @if($ann->description_localized)
                            <p class="text-gray-600 leading-relaxed text-sm line-clamp-2">{{ $ann->description_localized }}</p>
                            @endif
                        </div>
                    </div>
                </a>
            </li>
            @empty
            <li class="p-10 text-center text-gray-400">{{ __('app.announcements.no_results') }}</li>
            @endforelse
        </ul>
    </div>

    @if($announcements->hasPages())
    <div class="mt-10 text-center">
        @if($announcements->hasMorePages())
        <a href="{{ $announcements->nextPageUrl() }}" class="inline-flex items-center gap-2 px-8 py-3 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:border-brand hover:text-brand transition-colors shadow-sm">
            {{ __('app.announcements.load_more') }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </a>
        @endif
    </div>
    @endif
</div>
@endsection
