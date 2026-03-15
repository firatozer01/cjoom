@extends('layouts.admin')

@section('title', 'Kullanıcılar')

@section('admin-content')
<div class="flex items-center justify-between mb-8">
    <h1 class="text-2xl font-extrabold text-gray-900">Kullanıcılar</h1>
    <span class="text-sm text-gray-400">{{ $users->total() }} kullanıcı</span>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kullanıcı</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Şirket</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Takip</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Kayıt</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Rol</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $user->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-4 hidden md:table-cell">
                    @if($user->company)
                    <a href="{{ route('companies.show', $user->company) }}" class="text-brand hover:underline text-xs font-medium">{{ $user->company->name }}</a>
                    <span class="block text-[10px] text-gray-400 mt-0.5">{{ $user->company->is_approved ? 'Onaylı' : 'Beklemede' }}</span>
                    @else
                    <span class="text-gray-300 text-xs">—</span>
                    @endif
                </td>
                <td class="px-4 py-4 hidden lg:table-cell">
                    <span class="text-sm font-semibold text-gray-700">{{ $user->follows_count }}</span>
                    <span class="text-xs text-gray-400"> şirket</span>
                </td>
                <td class="px-4 py-4 hidden lg:table-cell text-xs text-gray-400">
                    {{ $user->created_at->format('d M Y') }}
                </td>
                <td class="px-4 py-4">
                    @if($user->is_admin)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-brand text-white">Admin</span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-gray-100 text-gray-600">Üye</span>
                    @endif
                </td>
                <td class="px-4 py-4 text-right">
                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                        @csrf
                        <button class="text-xs font-medium {{ $user->is_admin ? 'text-red-400 hover:text-red-600 hover:bg-red-50' : 'text-gray-400 hover:text-brand hover:bg-orange-50' }} px-3 py-1.5 rounded-lg transition-colors">
                            {{ $user->is_admin ? 'Admin Kaldır' : 'Admin Yap' }}
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $users->links() }}</div>
    @endif
</div>
@endsection
