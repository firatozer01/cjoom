@extends('layouts.admin')

@section('title', 'Dashboard')

@section('admin-content')
<h1 class="text-2xl font-extrabold text-gray-900 mb-8">Dashboard</h1>

{{-- İstatistik Kartları --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Toplam Şirket</p>
            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-900">{{ $stats['total_companies'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $stats['approved_companies'] }} onaylı • {{ $stats['pending_companies'] }} bekleyen</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Kullanıcılar</p>
            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-900">{{ $stats['total_users'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $stats['admin_users'] }} admin</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">İçerikler</p>
            <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5"/></svg>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-900">{{ $stats['total_contents'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $stats['total_videos'] }} video • {{ $stats['total_announcements'] }} duyuru</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Takipler</p>
            <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-900">{{ $stats['total_follows'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $stats['total_sectors'] }} sektör</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Onay Bekleyen Şirketler --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <span class="w-2 h-2 bg-brand rounded-full"></span>
                Onay Bekleyen
                @if($pendingCompanies->count())
                <span class="bg-brand text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $pendingCompanies->count() }}</span>
                @endif
            </h2>
            <a href="{{ route('admin.companies.index') }}" class="text-xs text-brand hover:text-brand-hover font-medium">Tümü &rarr;</a>
        </div>
        @forelse($pendingCompanies as $company)
        <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-b-0">
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-sm text-gray-900 truncate">{{ $company->name }}</p>
                <p class="text-xs text-gray-400">{{ $company->sector?->name }} • {{ $company->city }} • {{ $company->owner?->name }}</p>
            </div>
            <div class="flex items-center gap-2 ml-3">
                <a href="{{ route('admin.companies.edit', $company) }}" class="text-xs font-medium text-gray-400 hover:text-gray-600 px-2 py-1 rounded-lg hover:bg-gray-100 transition-colors">Düzenle</a>
                <form action="{{ route('admin.companies.approve', $company) }}" method="POST">
                    @csrf
                    <button class="text-xs font-bold bg-green-50 text-green-600 hover:bg-green-100 px-3 py-1.5 rounded-lg transition-colors">Onayla</button>
                </form>
            </div>
        </div>
        @empty
        <p class="text-sm text-gray-400 py-4 text-center">Bekleyen şirket yok</p>
        @endforelse
    </div>

    {{-- Son Eklenen İçerikler --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
                Son İçerikler
            </h2>
            <a href="{{ route('admin.contents.index') }}" class="text-xs text-brand hover:text-brand-hover font-medium">Tümü &rarr;</a>
        </div>
        @forelse($recentContents as $content)
        <div class="flex items-center gap-3 py-3 border-b border-gray-50 last:border-b-0">
            <div class="w-8 h-8 {{ $content->type === 'announcement' ? 'bg-gray-100' : 'bg-orange-50' }} rounded-lg flex items-center justify-center flex-shrink-0">
                @if($content->type === 'announcement')
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                @else
                <svg class="w-4 h-4 text-brand" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ $content->title }}</p>
                <p class="text-xs text-gray-400">{{ $content->company?->name }} • {{ $content->published_at?->diffForHumans() }}</p>
            </div>
        </div>
        @empty
        <p class="text-sm text-gray-400 py-4 text-center">İçerik yok</p>
        @endforelse
    </div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Son Kayıt Olan Kullanıcılar --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                Son Kullanıcılar
            </h2>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-brand hover:text-brand-hover font-medium">Tümü &rarr;</a>
        </div>
        @foreach($recentUsers as $user)
        <div class="flex items-center gap-3 py-3 border-b border-gray-50 last:border-b-0">
            <div class="w-8 h-8 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-gray-900 flex items-center gap-1.5">
                    {{ $user->name }}
                    @if($user->is_admin)
                    <span class="text-[9px] font-bold bg-brand text-white px-1.5 py-0.5 rounded uppercase">Admin</span>
                    @endif
                </p>
                <p class="text-xs text-gray-400">{{ $user->email }} • {{ $user->created_at->diffForHumans() }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- En Aktif Şirketler --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                En Aktif Şirketler
            </h2>
        </div>
        @foreach($topCompanies as $company)
        <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-b-0">
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ $company->name }}</p>
                <p class="text-xs text-gray-400">{{ $company->sector?->name }}</p>
            </div>
            <span class="text-xs font-bold text-brand bg-orange-50 px-2.5 py-1 rounded-lg ml-3">{{ $company->contents_count }} içerik</span>
        </div>
        @endforeach
    </div>

</div>
@endsection
