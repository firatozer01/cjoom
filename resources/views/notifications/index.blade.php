@extends('layouts.app')

@section('title', 'Bildirimler')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Bildirimler</h1>
            <p class="mt-1 text-gray-500 text-sm">Takip ettiğiniz şirketlerin güncellemeleri</p>
        </div>
        @if(auth()->user()->unreadNotifications()->count() > 0)
        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button class="inline-flex items-center gap-2 text-sm font-semibold text-brand hover:text-brand-hover border border-brand/30 hover:border-brand px-4 py-2 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Hepsini okundu işaretle
            </button>
        </form>
        @endif
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-xl text-sm text-green-700 font-medium">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @forelse($notifications as $notif)
        <a href="{{ route('notifications.read', $notif->id) }}"
            class="flex items-start gap-4 px-6 py-4 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-b-0 {{ is_null($notif->read_at) ? 'bg-orange-50/40' : '' }}">
            <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                @if(($notif->data['content_type'] ?? '') === 'announcement')
                <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3"/></svg>
                @else
                <svg class="w-5 h-5 text-brand" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="text-sm font-bold text-gray-900">{{ $notif->data['company_name'] ?? '' }}</span>
                    <span class="text-gray-300 text-xs">•</span>
                    <span class="text-xs text-gray-400">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-gray-600">{{ $notif->data['title'] ?? '' }}</p>
            </div>
            @if(is_null($notif->read_at))
            <div class="w-2.5 h-2.5 bg-brand rounded-full flex-shrink-0 mt-2"></div>
            @endif
        </a>
        @empty
        <div class="py-16 text-center">
            <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <p class="text-gray-500 font-medium text-sm mb-1">Henüz bildirim yok</p>
            <p class="text-gray-400 text-xs mb-5">Şirketleri takip ederek duyuru ve içeriklerden haberdar olun.</p>
            <a href="{{ route('companies.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand hover:text-brand-hover">
                Şirketleri Keşfet &rarr;
            </a>
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="mt-6">{{ $notifications->links() }}</div>
    @endif

</div>
@endsection
