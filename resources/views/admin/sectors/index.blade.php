@extends('layouts.admin')

@section('title', 'Sektörler')

@section('admin-content')
<div class="flex items-center justify-between mb-8">
    <h1 class="text-2xl font-extrabold text-gray-900">Sektörler</h1>
    <a href="{{ route('admin.sectors.create') }}" class="inline-flex items-center gap-2 bg-brand hover:bg-brand-hover text-white font-semibold py-2.5 px-5 rounded-xl transition-colors shadow-sm text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Sektör Ekle
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sektör Adı</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Slug</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Şirket Sayısı</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($sectors as $sector)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4 font-semibold text-gray-900">{{ $sector->name }}</td>
                <td class="px-4 py-4 text-gray-400 font-mono text-xs">{{ $sector->slug }}</td>
                <td class="px-4 py-4">
                    <span class="text-sm font-semibold text-gray-700">{{ $sector->companies_count }}</span>
                    <span class="text-xs text-gray-400"> şirket</span>
                </td>
                <td class="px-4 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.sectors.edit', $sector) }}" class="text-xs font-medium text-gray-400 hover:text-brand hover:bg-orange-50 px-3 py-1.5 rounded-lg transition-colors">Düzenle</a>
                        <form action="{{ route('admin.sectors.destroy', $sector) }}" method="POST" onsubmit="return confirm('{{ $sector->companies_count > 0 ? 'Bu sektörde şirket var! Yine de silmek istiyor musunuz?' : 'Silmek istediğinizden emin misiniz?' }}')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-medium text-gray-400 hover:text-red-500 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-colors">Sil</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-12 text-center text-gray-400 text-sm">Henüz sektör eklenmedi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
