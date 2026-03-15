@extends('layouts.admin')
@section('title', 'Sponsorlar')

@section('admin-content')
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sponsorlar</h1>
            <p class="text-sm text-gray-400 mt-1">{{ $sponsors->count() }} sponsor</p>
        </div>
        <a href="{{ route('admin.sponsors.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-bold text-white hover:opacity-90 transition-opacity" style="background:#f97316;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Sponsor Ekle
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    @if($sponsors->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 text-center py-20 text-gray-400">
        <svg class="w-14 h-14 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
        <p class="font-semibold text-gray-500 mb-1">Henüz sponsor eklenmedi</p>
        <p class="text-sm">Sponsor ekleyerek ana sayfada slider oluşturun.</p>
    </div>
    @else
    <div class="grid grid-cols-1 gap-4">
        @foreach($sponsors as $sponsor)
        <div class="bg-white rounded-2xl border border-gray-100 p-6 flex items-center gap-6 hover:shadow-md transition-shadow">
            {{-- Logo --}}
            <div class="w-32 h-16 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                @if($sponsor->logo_url)
                <img src="{{ $sponsor->logo_url }}" alt="{{ $sponsor->name }}" class="max-w-full max-h-full object-contain p-2">
                @else
                <span class="text-xs text-gray-400 font-medium">Logo yok</span>
                @endif
            </div>

            {{-- Bilgi --}}
            <div class="flex-grow min-w-0">
                <div class="flex items-center gap-3 mb-1">
                    <h3 class="text-base font-bold text-gray-900">{{ $sponsor->name }}</h3>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $sponsor->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $sponsor->is_active ? 'Aktif' : 'Pasif' }}
                    </span>
                </div>
                @if($sponsor->url)
                <a href="{{ $sponsor->url }}" target="_blank" class="text-sm text-brand hover:underline truncate block max-w-xs">{{ $sponsor->url }}</a>
                @else
                <span class="text-sm text-gray-400">URL belirtilmedi</span>
                @endif
            </div>

            {{-- Sıra --}}
            <div class="text-center flex-shrink-0 px-6 border-l border-gray-100">
                <span class="text-2xl font-black text-gray-300">{{ $sponsor->sort_order }}</span>
                <p class="text-xs text-gray-400 mt-0.5">Sıra</p>
            </div>

            {{-- İşlemler --}}
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('admin.sponsors.edit', $sponsor) }}" class="px-4 py-2 text-sm font-semibold rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">Düzenle</a>
                <form action="{{ route('admin.sponsors.destroy', $sponsor) }}" method="POST" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2 text-sm font-semibold rounded-xl bg-red-50 text-red-600 hover:bg-red-100 transition-colors">Sil</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
