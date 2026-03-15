@extends('layouts.admin')
@section('title', 'Sponsor Düzenle')

@section('admin-content')
<div class="p-8 max-w-xl">
    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('admin.sponsors.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Sponsor Düzenle</h1>
    </div>

    <form action="{{ route('admin.sponsors.update', $sponsor) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sponsor Adı *</label>
            <input type="text" name="name" value="{{ old('name', $sponsor->name) }}" required
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Website URL</label>
            <input type="url" name="url" value="{{ old('url', $sponsor->url) }}" placeholder="https://"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Logo</label>
            @if($sponsor->logo_url)
            <div class="mb-3 p-3 bg-gray-50 rounded-xl border border-gray-200 inline-block">
                <img src="{{ $sponsor->logo_url }}" alt="{{ $sponsor->name }}" class="h-12 object-contain">
            </div>
            @endif
            <input type="file" name="logo" accept="image/*"
                class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-brand hover:file:bg-orange-100">
            <p class="text-xs text-gray-400 mt-1">Boş bırakırsanız mevcut logo korunur.</p>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sıralama</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $sponsor->sort_order) }}" min="0"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Durum</label>
                <label class="flex items-center gap-2 mt-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $sponsor->is_active ? 'checked' : '' }} class="accent-orange-500 w-4 h-4">
                    <span class="text-sm text-gray-700">Aktif</span>
                </label>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white hover:opacity-90 transition-opacity" style="background:#f97316;">Güncelle</button>
            <a href="{{ route('admin.sponsors.index') }}" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition-colors">İptal</a>
        </div>
    </form>
</div>
@endsection
