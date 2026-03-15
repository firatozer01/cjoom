@extends('layouts.app')

@section('title', 'Hesabım')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Hesabım</h1>
            <p class="mt-1 text-gray-500 text-sm">Hoşgeldiniz, {{ auth()->user()->name }}</p>
        </div>
        @if($company && $company->is_approved)
        <a href="{{ route('dashboard.content.create') }}"
            class="inline-flex items-center gap-2 bg-brand hover:bg-brand-hover text-white font-semibold py-2.5 px-5 rounded-xl transition-colors shadow-sm text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            İçerik Ekle
        </a>
        @endif
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-xl text-sm text-green-700 font-medium flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if(!$company)
    {{-- Şirketi yok --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
            <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Şirketinizi platforma ekleyin</h2>
            <p class="text-gray-500 text-sm mb-6">Şirketinizin videolarını, duyurularını ve içeriklerini yayınlamak için başvuru yapın.</p>
            <a href="{{ route('companies.apply') }}"
                class="inline-flex items-center gap-2 bg-brand hover:bg-brand-hover text-white font-semibold py-3 px-8 rounded-xl transition-colors shadow-sm">
                Şirket Başvurusu Yap
            </a>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-bold text-gray-900 mb-4">Hızlı Linkler</h3>
            <div class="space-y-2">
                <a href="{{ route('companies.index') }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-brand transition-colors py-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                    Şirketleri Keşfet
                </a>
                <a href="{{ route('videos.index') }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-brand transition-colors py-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5"/></svg>
                    Videoları İzle
                </a>
                <a href="{{ route('announcements.index') }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-brand transition-colors py-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3"/></svg>
                    Duyurular
                </a>
                <a href="{{ route('notifications.index') }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-brand transition-colors py-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5"/></svg>
                    Bildirimlerim
                </a>
            </div>
        </div>
    </div>

    @elseif(!$company->is_approved)
    {{-- Onay bekliyor --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-8">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 bg-yellow-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-1">Başvurunuz İnceleniyor</h2>
                <p class="text-gray-500 text-sm"><strong class="text-gray-700">{{ $company->name }}</strong> için yaptığınız başvuru admin tarafından inceleniyor. Onaylandıktan sonra içerik ekleyebilirsiniz.</p>
            </div>
        </div>
    </div>

    {{-- Şirket Bilgileri --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-gray-900">Başvuru Bilgileri</h3>
            <a href="{{ route('dashboard.company.edit') }}" class="text-xs font-semibold text-brand hover:text-brand-hover transition-colors">Düzenle</a>
        </div>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-400 font-medium mb-0.5">Şirket Adı</dt><dd class="text-gray-900 font-semibold">{{ $company->name }}</dd></div>
            <div><dt class="text-gray-400 font-medium mb-0.5">Sektör</dt><dd class="text-gray-900">{{ $company->sector?->name ?? '—' }}</dd></div>
            <div><dt class="text-gray-400 font-medium mb-0.5">Şehir / Ülke</dt><dd class="text-gray-900">{{ $company->city }}{{ $company->country ? ', ' . $company->country : '' }}</dd></div>
            <div><dt class="text-gray-400 font-medium mb-0.5">Web Sitesi</dt><dd class="text-gray-900">{{ $company->website_url ?? '—' }}</dd></div>
        </dl>
    </div>

    @else
    {{-- Onaylı Şirket --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="text-3xl font-black text-brand mb-1">{{ $company->contents()->count() }}</div>
            <div class="text-sm text-gray-500 font-medium">Toplam İçerik</div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="text-3xl font-black text-brand mb-1">{{ $company->videos()->count() }}</div>
            <div class="text-sm text-gray-500 font-medium">Video</div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="text-3xl font-black text-brand mb-1">{{ $company->announcements()->count() }}</div>
            <div class="text-sm text-gray-500 font-medium">Duyuru</div>
        </div>
    </div>

    {{-- Şirket Kartı --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-gray-900">Şirket Profili</h3>
            <div class="flex items-center gap-3">
                <a href="{{ route('companies.show', $company) }}" class="text-xs font-semibold text-gray-500 hover:text-gray-700 transition-colors">Profili Görüntüle →</a>
                <a href="{{ route('dashboard.company.edit') }}" class="text-xs font-semibold text-brand hover:text-brand-hover transition-colors">Düzenle</a>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center flex-shrink-0 border border-gray-200">
                @if($company->logo_url)
                    <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="max-w-full max-h-full object-contain p-1">
                @else
                    <span class="text-2xl font-black text-gray-400">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
                @endif
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h4 class="text-lg font-bold text-gray-900">{{ $company->name }}</h4>
                    @if($company->is_verified)
                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                </div>
                <p class="text-sm text-gray-500">{{ $company->sector?->name }} • {{ $company->city }}{{ $company->country ? ', ' . $company->country : '' }}</p>
            </div>
        </div>
    </div>

    {{-- İçerik Listesi --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-900">İçeriklerim</h3>
            <a href="{{ route('dashboard.content.create') }}"
                class="inline-flex items-center gap-1.5 bg-brand hover:bg-brand-hover text-white text-xs font-bold py-2 px-4 rounded-lg transition-colors">
                + İçerik Ekle
            </a>
        </div>
        @if($company->contents->count())
        <ul class="divide-y divide-gray-50">
            @foreach($company->contents->sortByDesc('published_at') as $item)
            <li class="flex items-center gap-4 p-5 hover:bg-gray-50/50 transition-colors">
                <div class="w-10 h-10 rounded-xl {{ $item->type === 'announcement' ? 'bg-gray-50' : 'bg-orange-50' }} flex items-center justify-center flex-shrink-0 border {{ $item->type === 'announcement' ? 'border-gray-100' : 'border-orange-100' }}">
                    @if($item->type === 'announcement')
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14"/></svg>
                    @else
                    <svg class="w-5 h-5 text-brand" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    @endif
                </div>
                <div class="flex-grow min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider {{ $item->type === 'announcement' ? 'text-gray-500' : 'text-brand' }}">{{ $item->type_label }}</span>
                        <span class="text-xs text-gray-300">•</span>
                        <span class="text-xs text-gray-400">{{ $item->published_at?->format('d M Y') }}</span>
                    </div>
                    <h4 class="text-sm font-semibold text-gray-900 truncate">{{ $item->title }}</h4>
                </div>
                <form action="{{ route('dashboard.content.destroy', $item) }}" method="POST" onsubmit="return confirm('Bu içeriği silmek istediğinizden emin misiniz?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 text-gray-300 hover:text-red-500 transition-colors rounded-lg hover:bg-red-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </li>
            @endforeach
        </ul>
        @else
        <div class="p-12 text-center text-gray-400">
            <p class="text-sm">Henüz içerik eklemediniz.</p>
        </div>
        @endif
    </div>
    @endif

    {{-- Takip Edilen Şirketlerin Akışı --}}
    @if($followedFeed->count())
    <div class="mt-10">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-gray-900">Takip Ettiğim Şirketlerden</h3>
            <a href="{{ route('companies.index') }}" class="text-xs text-brand hover:text-brand-hover font-medium">Şirket Keşfet &rarr;</a>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <ul class="divide-y divide-gray-50">
                @foreach($followedFeed as $item)
                @php
                    $itemUrl = $item->type === 'announcement'
                        ? route('announcements.show', $item)
                        : route('videos.show', $item);
                @endphp
                <li class="p-4 hover:bg-gray-50/50 transition-colors">
                    <a href="{{ $itemUrl }}" class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl {{ $item->type === 'announcement' ? 'bg-gray-50 border-gray-100' : 'bg-orange-50 border-orange-100' }} flex items-center justify-center flex-shrink-0 border">
                            @if($item->type === 'announcement')
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3"/></svg>
                            @else
                            <svg class="w-5 h-5 text-brand" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            @endif
                        </div>
                        <div class="flex-grow min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="text-xs font-bold text-brand">{{ $item->company->name }}</span>
                                <span class="text-xs text-gray-300">•</span>
                                <span class="text-[10px] font-medium uppercase tracking-wider text-gray-400">{{ $item->type_label }}</span>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-900 truncate hover:text-brand">{{ $item->title }}</h4>
                        </div>
                        <span class="text-xs text-gray-400 flex-shrink-0">{{ $item->published_at?->diffForHumans() }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @elseif(auth()->user()->follows()->count() === 0)
    <div class="mt-10 bg-white rounded-2xl shadow-sm border border-dashed border-gray-200 p-8 text-center">
        <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
        </div>
        <p class="text-sm font-semibold text-gray-700 mb-1">Henüz şirket takip etmiyorsunuz</p>
        <p class="text-xs text-gray-400 mb-4">Şirketleri takip ederek duyuru ve içeriklerinden haberdar olun.</p>
        <a href="{{ route('companies.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand hover:text-brand-hover transition-colors">
            Şirketleri Keşfet &rarr;
        </a>
    </div>
    @endif

</div>
@endsection
