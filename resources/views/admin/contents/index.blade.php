@extends('layouts.admin')

@section('title', 'İçerikler')

@section('admin-content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900">İçerikler</h1>
        <p class="text-sm text-gray-400 mt-0.5">{{ $contents->total() }} içerik</p>
    </div>
    <a href="{{ route('admin.contents.create') }}" class="inline-flex items-center gap-2 bg-brand hover:bg-brand-hover text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Yeni İçerik
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50/80 border-b border-gray-100">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider w-12"></th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Başlık</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Şirket</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Tür</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Tarih</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($contents as $content)
            <tr class="hover:bg-gray-50/50 transition-colors">
                {{-- Thumbnail --}}
                <td class="px-5 py-3">
                    <div class="w-14 h-10 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0 flex items-center justify-center border border-gray-100">
                        @if($content->thumbnail_url)
                            <img src="{{ $content->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                        @elseif($content->type === 'announcement')
                            <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                        @else
                            <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        @endif
                    </div>
                </td>
                <td class="px-4 py-3">
                    @if($content->type === 'announcement')
                        <a href="{{ route('announcements.show', $content) }}" target="_blank" class="font-semibold text-gray-900 hover:text-brand transition-colors line-clamp-1">{{ $content->title }}</a>
                    @else
                        <a href="{{ route('videos.show', $content) }}" target="_blank" class="font-semibold text-gray-900 hover:text-brand transition-colors line-clamp-1">{{ $content->title }}</a>
                    @endif
                </td>
                <td class="px-4 py-3 hidden md:table-cell">
                    <span class="text-sm text-gray-600">{{ $content->company->name }}</span>
                </td>
                <td class="px-4 py-3 hidden sm:table-cell">
                    <span class="inline-flex px-2.5 py-1 text-[11px] font-bold rounded-lg
                        {{ $content->type === 'announcement' ? 'bg-gray-100 text-gray-600' : 'bg-orange-50 text-brand' }}">
                        {{ $content->type_label }}
                    </span>
                </td>
                <td class="px-4 py-3 hidden lg:table-cell text-xs text-gray-400">
                    {{ $content->published_at?->format('d.m.Y H:i') }}
                </td>
                <td class="px-4 py-3 text-right">
                    <form action="{{ route('admin.contents.destroy', $content) }}" method="POST" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                        @csrf @method('DELETE')
                        <button class="p-1.5 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-16 text-center text-gray-400 text-sm">Henüz içerik eklenmedi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@if($contents->hasPages())
<div class="mt-6">{{ $contents->links() }}</div>
@endif
@endsection
