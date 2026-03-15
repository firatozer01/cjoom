<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $locale    = app()->getLocale();
        $siteName  = \App\Models\Setting::get('site_name', 'CJOOM');
        $siteFavicon = \App\Models\Setting::get('site_favicon');
        $gaId      = \App\Models\Setting::get('google_analytics_id');
        $pageTitle = trim(strip_tags(\View::yieldContent('title')));
        $pageDesc  = trim(strip_tags(\View::yieldContent('description')));
        $siteDesc  = $locale === 'en'
            ? 'Discover corporate videos, announcements and interviews of companies.'
            : 'Şirketlerin kurumsal tanıtım videolarını, duyurularını ve röportajlarını keşfedin.';
        $canonicalUrl = url()->current();

        // Locale-aware alternate URLs for hreflang
        $currentRouteName = Route::currentRouteName();
        $routeParams      = request()->route()?->parameters() ?? [];
        $hreflangTr = $canonicalUrl;
        $hreflangEn = $canonicalUrl;
        $trRouteMap = [
            'companies.index'     => 'companies.index',
            'companies.index.en'  => 'companies.index',
            'companies.show'      => 'companies.show',
            'companies.show.en'   => 'companies.show',
            'videos.index'        => 'videos.index',
            'videos.index.en'     => 'videos.index',
            'videos.show'         => 'videos.show',
            'videos.show.en'      => 'videos.show',
            'announcements.index' => 'announcements.index',
            'announcements.index.en' => 'announcements.index',
            'announcements.show'  => 'announcements.show',
            'announcements.show.en' => 'announcements.show',
        ];
        $enRouteMap = [
            'companies.index'     => 'companies.index.en',
            'companies.index.en'  => 'companies.index.en',
            'companies.show'      => 'companies.show.en',
            'companies.show.en'   => 'companies.show.en',
            'videos.index'        => 'videos.index.en',
            'videos.index.en'     => 'videos.index.en',
            'videos.show'         => 'videos.show.en',
            'videos.show.en'      => 'videos.show.en',
            'announcements.index' => 'announcements.index.en',
            'announcements.index.en' => 'announcements.index.en',
            'announcements.show'  => 'announcements.show.en',
            'announcements.show.en' => 'announcements.show.en',
        ];
        try {
            if (isset($trRouteMap[$currentRouteName])) {
                $hreflangTr = route($trRouteMap[$currentRouteName], $routeParams);
                $hreflangEn = route($enRouteMap[$currentRouteName], $routeParams);
            }
        } catch (\Throwable $e) {}
    @endphp

    <title>{{ $pageTitle ? $pageTitle . ' — ' . $siteName : $siteName . ($locale === 'en' ? ' — Corporate Directory' : ' — Kurumsal Video Rehberi') }}</title>
    <meta name="description" content="{{ $pageDesc ?: $siteDesc }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $pageTitle ?: $siteName }}">
    <meta property="og:description" content="{{ $pageDesc ?: $siteDesc }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="{{ $locale === 'en' ? 'en_US' : 'tr_TR' }}">
    <meta property="og:locale:alternate" content="{{ $locale === 'en' ? 'tr_TR' : 'en_US' }}">
    <meta property="og:site_name" content="{{ $siteName }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle ?: $siteName }}">
    <meta name="twitter:description" content="{{ $pageDesc ?: $siteDesc }}">

    {{-- hreflang SEO --}}
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="tr" href="{{ $hreflangTr }}">
    <link rel="alternate" hreflang="en" href="{{ $hreflangEn }}">
    <link rel="alternate" hreflang="x-default" href="{{ $hreflangTr }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('sitemap') }}">

    {{-- Favicon --}}
    @if($siteFavicon)
    <link rel="icon" href="{{ Storage::url($siteFavicon) }}">
    @else
    <link rel="icon" href="/favicon.ico">
    @endif

    {{-- Google Analytics --}}
    @if($gaId)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $gaId }}');</script>
    @endif

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen" style="font-family:'Inter',sans-serif;">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2">
                        @php $siteLogo = \App\Models\Setting::get('site_logo'); @endphp
                        @if($siteLogo)
                        <img src="{{ Storage::url($siteLogo) }}" alt="{{ $siteName }}" style="height:64px;max-width:220px;object-fit:contain;">
                        @else
                        <div class="w-8 h-8 rounded-lg bg-brand flex items-center justify-center text-white font-bold text-xl">C</div>
                        <span class="text-2xl font-bold text-gray-900 tracking-tight">{{ $siteName }}</span>
                        @endif
                    </a>
                </div>

                {{-- Desktop Nav --}}
                @php
                    $navCompanies    = $locale === 'en' ? route('companies.index.en')    : route('companies.index');
                    $navVideos       = $locale === 'en' ? route('videos.index.en')       : route('videos.index');
                    $navAnnouncements= $locale === 'en' ? route('announcements.index.en'): route('announcements.index');
                @endphp
                <div class="hidden md:flex md:items-center md:space-x-6">
                    <a href="{{ $navCompanies }}" class="@if(request()->routeIs('companies.*')) text-brand border-b-2 border-brand @else text-gray-600 hover:text-brand @endif px-3 py-[28px] text-sm font-medium transition-colors">{{ __('app.nav.companies') }}</a>
                    <a href="{{ $navVideos }}" class="@if(request()->routeIs('videos.*')) text-brand border-b-2 border-brand @else text-gray-600 hover:text-brand @endif px-3 py-[28px] text-sm font-medium transition-colors">{{ __('app.nav.videos') }}</a>
                    <a href="{{ $navAnnouncements }}" class="@if(request()->routeIs('announcements.*')) text-brand border-b-2 border-brand @else text-gray-600 hover:text-brand @endif px-3 py-[28px] text-sm font-medium transition-colors">{{ __('app.nav.announcements') }}</a>

                    <div class="border-l border-gray-200 h-6 mx-1"></div>

                    {{-- TR / EN Toggle --}}
                    <div class="flex items-center rounded-xl overflow-hidden border border-gray-200 shadow-sm">
                        <a href="{{ route('lang.switch', 'tr') }}"
                           class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold transition-all {{ $locale === 'tr' ? 'text-white' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}"
                           style="{{ $locale === 'tr' ? 'background:#f97316;' : '' }}">
                            🇹🇷 <span>TR</span>
                        </a>
                        <div class="w-px h-5 bg-gray-200"></div>
                        <a href="{{ route('lang.switch', 'en') }}"
                           class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold transition-all {{ $locale === 'en' ? 'text-white' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}"
                           style="{{ $locale === 'en' ? 'background:#f97316;' : '' }}">
                            🇬🇧 <span>EN</span>
                        </a>
                    </div>

                    <div class="border-l border-gray-200 h-6 mx-1"></div>

                    @auth
                        {{-- Bildirim Zili --}}
                        @php $unreadCount = auth()->user()->unreadNotifications()->count(); @endphp
                        <div class="relative" id="notif-wrapper">
                            <button onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')" class="relative p-2 text-gray-500 hover:text-brand transition-colors rounded-lg hover:bg-orange-50">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                @if($unreadCount > 0)
                                <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-brand text-white text-[10px] font-bold rounded-full flex items-center justify-center leading-none">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                                @endif
                            </button>
                            {{-- Dropdown --}}
                            <div id="notif-dropdown" class="hidden absolute right-0 top-full mt-2 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden z-50" style="width:360px;">
                                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                                    <span class="text-sm font-bold text-gray-900">{{ __('app.nav.notifications') }}</span>
                                    @if($unreadCount > 0)
                                    <form action="{{ route('notifications.read-all') }}" method="POST">
                                        @csrf
                                        <button class="text-xs text-brand hover:text-brand-hover font-medium">{{ __('app.nav.mark_all_read') }}</button>
                                    </form>
                                    @endif
                                </div>
                                @php $latestNotifs = auth()->user()->notifications()->latest()->take(5)->get(); @endphp
                                @forelse($latestNotifs as $notif)
                                <a href="{{ route('notifications.read', $notif->id) }}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors {{ is_null($notif->read_at) ? 'bg-orange-50/50' : '' }}">
                                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-semibold text-gray-900 truncate">{{ $notif->data['company_name'] }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ $notif->data['title'] }}</p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $notif->created_at->diffForHumans() }}</p>
                                    </div>
                                    @if(is_null($notif->read_at))
                                    <div class="w-2 h-2 bg-brand rounded-full flex-shrink-0 mt-2"></div>
                                    @endif
                                </a>
                                @empty
                                <div class="px-4 py-8 text-center text-xs text-gray-400">{{ __('app.nav.no_notifications') }}</div>
                                @endforelse
                                <a href="{{ route('notifications.index') }}" class="block text-center text-xs font-semibold text-brand hover:text-brand-hover py-3 border-t border-gray-100 hover:bg-orange-50 transition-colors">{{ __('app.nav.see_all_notifications') }}</a>
                            </div>
                        </div>

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-brand px-3 py-2 text-sm font-medium transition-colors">{{ __('app.nav.admin') }}</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard*')) text-brand border-b-2 border-brand @else text-gray-600 hover:text-brand @endif px-3 py-[28px] text-sm font-medium transition-colors">{{ __('app.nav.my_account') }}</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button class="text-gray-600 hover:text-brand px-3 py-2 text-sm font-medium transition-colors">{{ __('app.nav.logout') }}</button>
                        </form>
                    @else
                        <a href="{{ route('register') }}" class="text-gray-600 hover:text-brand px-3 py-2 text-sm font-medium transition-colors">{{ __('app.nav.register') }}</a>
                        <a href="{{ route('login') }}" class="bg-brand hover:bg-brand-hover text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors shadow-sm">{{ __('app.nav.login') }}</a>
                    @endauth
                </div>

                {{-- Mobil Menü Butonu --}}
                <div class="flex items-center gap-2 md:hidden">
                    {{-- TR/EN Mobile --}}
                    <div class="flex items-center rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                        <a href="{{ route('lang.switch', 'tr') }}" class="flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold transition-all {{ $locale === 'tr' ? 'text-white' : 'text-gray-500' }}" style="{{ $locale === 'tr' ? 'background:#f97316;' : '' }}">🇹🇷 TR</a>
                        <div class="w-px h-4 bg-gray-200"></div>
                        <a href="{{ route('lang.switch', 'en') }}" class="flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold transition-all {{ $locale === 'en' ? 'text-white' : 'text-gray-500' }}" style="{{ $locale === 'en' ? 'background:#f97316;' : '' }}">🇬🇧 EN</a>
                    </div>
                    @auth
                    @php $unreadCount = $unreadCount ?? auth()->user()->unreadNotifications()->count(); @endphp
                    <a href="{{ route('notifications.index') }}" class="relative p-2 text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-brand text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </a>
                    @endauth
                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="text-gray-500 hover:text-gray-900 p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobil Menü --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ $navCompanies }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand hover:bg-orange-50 rounded-lg">{{ __('app.nav.companies') }}</a>
                <a href="{{ $navVideos }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand hover:bg-orange-50 rounded-lg">{{ __('app.nav.videos') }}</a>
                <a href="{{ $navAnnouncements }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand hover:bg-orange-50 rounded-lg">{{ __('app.nav.announcements') }}</a>
                <div class="border-t border-gray-100 my-2"></div>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand hover:bg-orange-50 rounded-lg">{{ __('app.nav.admin') }}</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand hover:bg-orange-50 rounded-lg">{{ __('app.nav.my_account') }}</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="block w-full text-left px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand hover:bg-orange-50 rounded-lg">{{ __('app.nav.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" class="block px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand hover:bg-orange-50 rounded-lg">{{ __('app.nav.register') }}</a>
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-sm font-bold text-brand hover:bg-orange-50 rounded-lg">{{ __('app.nav.login') }}</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-100 py-10 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-400">
            {{ str_replace(':year', date('Y'), __('app.footer.text')) }}
        </div>
    </footer>

@stack('scripts')
<script>
// Bildirim dropdown dışına tıklayınca kapat
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('notif-wrapper');
    const dropdown = document.getElementById('notif-dropdown');
    if (wrapper && dropdown && !wrapper.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
});
</script>
</body>
</html>
