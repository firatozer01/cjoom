@extends('layouts.admin')

@section('title', 'Sektör Düzenle')

@section('admin-content')
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.sectors.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-2xl font-extrabold text-gray-900">Sektör Düzenle</h1>
</div>

<div class="max-w-lg bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-xl text-sm text-red-600">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    @endif

    <form action="{{ route('admin.sectors.update', $sector) }}" method="POST" class="space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sektör Adı <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $sector->name) }}" required
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors">
        </div>
        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="bg-brand hover:bg-brand-hover text-white font-semibold py-3 px-8 rounded-xl transition-colors shadow-sm text-sm">Güncelle</button>
            <a href="{{ route('admin.sectors.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium">İptal</a>
        </div>
    </form>
</div>
@endsection
