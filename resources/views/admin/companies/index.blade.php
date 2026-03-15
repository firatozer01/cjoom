@extends('layouts.admin')

@section('title', 'Şirketler')

@section('admin-content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-extrabold text-gray-900">Şirketler</h1>
    <a href="{{ route('admin.companies.create') }}" class="bg-brand hover:bg-brand-hover text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors shadow-sm">+ Yeni Şirket</a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Şirket</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sektör</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Durum</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tarih</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($companies as $company)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="font-semibold text-gray-900">{{ $company->name }}</div>
                    <div class="text-xs text-gray-400">{{ $company->city }}</div>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $company->sector?->name ?? '—' }}</td>
                <td class="px-6 py-4">
                    @if($company->is_approved)
                        <span class="inline-flex px-2 py-1 text-xs font-bold bg-green-50 text-green-600 rounded-full">Onaylı</span>
                    @else
                        <span class="inline-flex px-2 py-1 text-xs font-bold bg-orange-50 text-brand rounded-full">Bekliyor</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-400 text-xs">{{ $company->created_at->format('d.m.Y') }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2 justify-end">
                        @if(!$company->is_approved)
                        <form action="{{ route('admin.companies.approve', $company) }}" method="POST">
                            @csrf
                            <button class="text-xs font-bold text-green-600 hover:text-green-700">Onayla</button>
                        </form>
                        @endif
                        <a href="{{ route('admin.companies.edit', $company) }}" class="text-xs font-bold text-brand hover:text-brand-hover">Düzenle</a>
                        <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-bold text-red-500 hover:text-red-700">Sil</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">Henüz şirket eklenmedi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $companies->links() }}</div>
@endsection
