@extends('layouts.app')
@section('title', $company->name)
@section('description', $company->description_localized)

@section('content')

{{-- KAPAK --}}
<div style="width:100%;height:260px;overflow:hidden;position:relative;background:#0f172a;">
    @if($company->cover_url)
        <img src="{{ $company->cover_url }}" alt="{{ $company->name }}"
             style="width:100%;height:100%;object-fit:cover;">
        <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0) 40%,rgba(0,0,0,0.5) 100%);"></div>
    @else
        <div style="position:absolute;inset:0;background:linear-gradient(135deg,#0f172a,#1e293b);"></div>
        <div style="position:absolute;inset:0;background-image:radial-gradient(rgba(249,115,22,0.15) 1px,transparent 1px);background-size:30px 30px;"></div>
    @endif
</div>

{{-- BAŞLIK KARTI --}}
<div style="background:#fff;border-bottom:1px solid #f1f5f9;">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" style="position:relative;">

        {{-- Logo: absolute, cover'ın üzerine biner --}}
        <div style="position:absolute;top:-44px;left:24px;width:88px;height:88px;border-radius:16px;background:#fff;border:4px solid #fff;box-shadow:0 4px 20px rgba(0,0,0,0.14);overflow:hidden;display:flex;align-items:center;justify-content:center;z-index:10;">
            @if($company->logo_url)
                <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" style="width:100%;height:100%;object-fit:contain;padding:6px;">
            @else
                <span style="font-size:2.2rem;font-weight:900;color:#9ca3af;">{{ strtoupper(substr($company->name,0,1)) }}</span>
            @endif
        </div>

        {{-- İsim + Meta + Butonlar — logoya yer bırakmak için padding-top:52px --}}
        <div style="display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:16px;padding-top:52px;padding-bottom:20px;padding-left:108px;">

            {{-- İsim & Meta --}}
            <div style="flex:1;min-width:200px;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:6px;">
                    <h1 style="font-size:1.6rem;font-weight:900;color:#111827;line-height:1.2;margin:0;">{{ $company->name }}</h1>
                    @if($company->is_verified)
                    <span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;background:#f97316;color:#fff;">
                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        {{ __('app.company.verified') }}
                    </span>
                    @endif
                </div>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:6px;font-size:13px;color:#6b7280;">
                    @if($company->sector)
                        <span style="font-weight:600;color:#374151;">{{ $company->sector->name }}</span>
                        <span style="color:#d1d5db;">·</span>
                    @endif
                    @if($company->city || $company->country)
                        <span>📍 {{ $company->city }}{{ ($company->city && $company->country) ? ', ' : '' }}{{ $company->country }}</span>
                    @endif
                    @if($company->founded_year)
                        <span style="color:#d1d5db;">·</span>
                        <span>{{ $company->founded_year }} {{ __('app.company.since') }}</span>
                    @endif
                    @if($company->employee_count)
                        <span style="color:#d1d5db;">·</span>
                        <span>{{ $company->employee_count }} {{ __('app.company.employees') }}</span>
                    @endif
                </div>
            </div>

            {{-- Sağ: Sosyal + Butonlar --}}
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding-top:4px;">
                {{-- Sosyal ikonlar --}}
                @foreach([
                    ['url' => $company->linkedin_url,  'label' => 'LinkedIn',   'color' => '#0077b5', 'svg' => '<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>'],
                    ['url' => $company->twitter_url,   'label' => 'X',          'color' => '#000',    'svg' => '<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.748l7.73-8.835L1.254 2.25H8.08l4.264 5.637L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/>'],
                    ['url' => $company->instagram_url, 'label' => 'Instagram',  'color' => '#E1306C', 'svg' => '<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>'],
                    ['url' => $company->facebook_url,  'label' => 'Facebook',   'color' => '#1877F2', 'svg' => '<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>'],
                    ['url' => $company->youtube_channel_url, 'label' => 'YouTube', 'color' => '#FF0000', 'svg' => '<path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>'],
                ] as $social)
                    @if($social['url'])
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener" title="{{ $social['label'] }}"
                        class="social-icon-btn"
                        style="width:34px;height:34px;border-radius:8px;border:1.5px solid #e5e7eb;background:#fff;display:flex;align-items:center;justify-content:center;color:#9ca3af;transition:all 0.15s;"
                        onmouseover="this.style.background='{{ $social['color'] }}';this.style.borderColor='{{ $social['color'] }}';this.style.color='#fff';"
                        onmouseout="this.style.background='#fff';this.style.borderColor='#e5e7eb';this.style.color='#9ca3af';">
                        <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">{!! $social['svg'] !!}</svg>
                    </a>
                    @endif
                @endforeach

                @if($company->website_url)
                <a href="{{ $company->website_url }}" target="_blank" rel="noopener"
                    style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;font-size:13px;font-weight:600;color:#374151;background:#fff;border:1.5px solid #e5e7eb;border-radius:10px;text-decoration:none;transition:all 0.15s;white-space:nowrap;"
                    onmouseover="this.style.borderColor='#111';this.style.color='#111';"
                    onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#374151';">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    {{ __('app.company.website') }}
                </a>
                @endif

                @auth
                @php $isFollowing = auth()->user()->isFollowing($company); @endphp
                <form action="{{ route('companies.follow', $company) }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit"
                        style="display:inline-flex;align-items:center;gap:6px;padding:7px 16px;font-size:13px;font-weight:700;border-radius:10px;border:1.5px solid;cursor:pointer;transition:all 0.15s;white-space:nowrap;
                        {{ $isFollowing ? 'background:#f97316;border-color:#f97316;color:#fff;' : 'background:#fff;border-color:#e5e7eb;color:#374151;' }}"
                        onmouseover="{{ $isFollowing ? "this.style.background='#ea6c0a';this.style.borderColor='#ea6c0a';" : "this.style.borderColor='#f97316';this.style.color='#f97316';" }}"
                        onmouseout="{{ $isFollowing ? "this.style.background='#f97316';this.style.borderColor='#f97316';" : "this.style.borderColor='#e5e7eb';this.style.color='#374151';" }}">
                        @if($isFollowing)
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            {{ __('app.company.following') }}
                        @else
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            {{ __('app.company.follow') }}
                        @endif
                    </button>
                </form>
                @endauth
            </div>
        </div>{{-- /İsim+Butonlar --}}

        {{-- İstatistik Satırı --}}
        <div style="display:flex;align-items:center;gap:0;border-top:1px solid #f1f5f9;overflow-x:auto;">
            @php
                $stats = [
                    ['val' => $company->followers()->count(), 'label' => __('app.company.followers')],
                    ['val' => $company->videos()->count(),    'label' => __('app.company.videos')],
                    ['val' => $company->announcements()->count(), 'label' => __('app.company.announcements')],
                ];
                if($company->founded_year) $stats[] = ['val' => $company->founded_year, 'label' => __('app.company.founded')];
                if($company->employee_count) $stats[] = ['val' => $company->employee_count, 'label' => __('app.company.employees')];
            @endphp
            @foreach($stats as $i => $stat)
                @if($i > 0)
                <div style="width:1px;height:32px;background:#f1f5f9;flex-shrink:0;"></div>
                @endif
                <div style="padding:14px 20px;text-align:center;flex-shrink:0;">
                    <div style="font-size:18px;font-weight:900;color:#111827;line-height:1;">{{ $stat['val'] }}</div>
                    <div style="font-size:11px;color:#9ca3af;font-weight:500;margin-top:2px;">{{ $stat['label'] }}</div>
                </div>
            @endforeach
            @if($company->phone)
            <div style="width:1px;height:32px;background:#f1f5f9;flex-shrink:0;"></div>
            <div style="padding:14px 20px;flex-shrink:0;">
                <div style="font-size:13px;font-weight:600;color:#111827;white-space:nowrap;">{{ $company->phone }}</div>
                <div style="font-size:11px;color:#9ca3af;font-weight:500;margin-top:2px;">{{ __('app.company.phone') }}</div>
            </div>
            @endif
            @if($company->website_url)
            <div style="width:1px;height:32px;background:#f1f5f9;flex-shrink:0;"></div>
            <div style="padding:14px 20px;flex-shrink:0;">
                <a href="{{ $company->website_url }}" target="_blank" rel="noopener"
                   style="font-size:13px;font-weight:600;color:#f97316;text-decoration:none;white-space:nowrap;">
                    {{ parse_url($company->website_url, PHP_URL_HOST) }}
                </a>
                <div style="font-size:11px;color:#9ca3af;font-weight:500;margin-top:2px;">{{ __('app.company.website') }}</div>
            </div>
            @endif
        </div>

        {{-- Tab Navigasyon --}}
        <div style="display:flex;border-top:1px solid #f1f5f9;overflow-x:auto;gap:0;">
            @php
                $tabs = [
                    ['href' => '#hakkimizda', 'label' => __('app.company.about'),          'badge' => null],
                    ['href' => '#videolar',   'label' => __('app.company.videos_section'), 'badge' => $videos->count() ?: null],
                    ['href' => '#duyurular',  'label' => __('app.company.ann_section'),    'badge' => $announcements->count() ?: null],
                    ['href' => '#icerikler',  'label' => __('app.company.all_content'),    'badge' => null],
                ];
            @endphp
            @foreach($tabs as $tab)
            <a href="{{ $tab['href'] }}"
               class="ctab"
               data-href="{{ $tab['href'] }}"
               style="display:inline-flex;align-items:center;gap:5px;padding:14px 18px;font-size:13px;font-weight:600;color:#6b7280;border-bottom:3px solid transparent;text-decoration:none;white-space:nowrap;transition:all 0.15s;"
               onmouseover="if(!this.classList.contains('ctab-active')){this.style.color='#111827';}"
               onmouseout="if(!this.classList.contains('ctab-active')){this.style.color='#6b7280';}">
                {{ $tab['label'] }}
                @if($tab['badge'])
                <span style="font-size:10px;font-weight:700;padding:1px 6px;border-radius:999px;background:#fff7ed;color:#f97316;">{{ $tab['badge'] }}</span>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</div>

{{-- ANA İÇERİK --}}
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" style="padding-top:40px;padding-bottom:60px;">

    {{-- ======= HAKKIMIZDA ======= --}}
    @if($company->description_localized)
    <section id="hakkimizda" style="scroll-margin-top:180px;margin-bottom:40px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
            <div style="width:4px;height:24px;border-radius:999px;background:#f97316;flex-shrink:0;"></div>
            <h2 style="font-size:1.2rem;font-weight:900;color:#111827;margin:0;">{{ __('app.company.about') }}</h2>
        </div>
        <div style="background:#fff;border-radius:20px;border:1px solid #f1f5f9;box-shadow:0 1px 8px rgba(0,0,0,0.05);overflow:hidden;">
            <div style="padding:28px 32px;">
                <p style="color:#4b5563;font-size:15px;line-height:1.75;margin:0;white-space:pre-line;">{{ $company->description_localized }}</p>
            </div>
            @if($company->employee_count || $company->founded_year || $company->brands_localized)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));border-top:1px solid #f8fafc;">
                @if($company->employee_count)
                <div style="padding:16px 24px;border-right:1px solid #f8fafc;">
                    <div style="font-size:11px;color:#9ca3af;font-weight:500;margin-bottom:4px;text-transform:uppercase;letter-spacing:0.05em;">{{ __('app.company.employee_count') }}</div>
                    <div style="font-size:14px;font-weight:700;color:#111827;">{{ $company->employee_count }}</div>
                </div>
                @endif
                @if($company->founded_year)
                <div style="padding:16px 24px;border-right:1px solid #f8fafc;">
                    <div style="font-size:11px;color:#9ca3af;font-weight:500;margin-bottom:4px;text-transform:uppercase;letter-spacing:0.05em;">{{ __('app.company.founded_year') }}</div>
                    <div style="font-size:14px;font-weight:700;color:#111827;">{{ $company->founded_year }}</div>
                </div>
                @endif
                @if($company->brands_localized)
                <div style="padding:16px 24px;">
                    <div style="font-size:11px;color:#9ca3af;font-weight:500;margin-bottom:4px;text-transform:uppercase;letter-spacing:0.05em;">{{ __('app.company.brands') }}</div>
                    <div style="font-size:14px;font-weight:700;color:#111827;">{{ $company->brands_localized }}</div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- ======= KURUMSAL TANITIM VİDEOSU ======= --}}
    @php
        $mainYtId = $mainVimeoId = null;
        if ($company->main_video_url) {
            if (preg_match('/(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $company->main_video_url, $m)) {
                $mainYtId = $m[1];
            } elseif (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $company->main_video_url, $m)) {
                $mainVimeoId = $m[1];
            }
        }
    @endphp
    @if($mainYtId || $mainVimeoId)
    <section style="scroll-margin-top:180px;margin-bottom:40px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
            <div style="width:4px;height:24px;border-radius:999px;background:#f97316;flex-shrink:0;"></div>
            <h2 style="font-size:1.2rem;font-weight:900;color:#111827;margin:0;">{{ __('app.company.intro_video') }}</h2>
        </div>
        <div style="border-radius:20px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.1);background:#000;position:relative;aspect-ratio:16/9;">
            @if($mainYtId)
            <iframe
                src="https://www.youtube-nocookie.com/embed/{{ $mainYtId }}?rel=0&modestbranding=1"
                style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>
            @else
            <iframe src="https://player.vimeo.com/video/{{ $mainVimeoId }}?color=f97316&byline=0&portrait=0"
                style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;"
                allow="autoplay; fullscreen" allowfullscreen></iframe>
            @endif
        </div>
    </section>
    @endif

    {{-- ======= VİDEO GALERİSİ ======= --}}
    @if($videos->count())
    <section id="videolar" style="scroll-margin-top:180px;margin-bottom:40px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:4px;height:24px;border-radius:999px;background:#f97316;flex-shrink:0;"></div>
                <h2 style="font-size:1.2rem;font-weight:900;color:#111827;margin:0;">{{ __('app.company.videos_section') }}</h2>
            </div>
            <a href="{{ route('videos.index', ['sirket' => $company->id]) }}"
               style="font-size:13px;font-weight:600;color:#f97316;text-decoration:none;">{{ __('app.company.see_all_videos') }}</a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
            @foreach($videos as $video)
            <a href="{{ route('videos.show', $video) }}"
               style="display:block;background:#fff;border-radius:16px;border:1px solid #f1f5f9;box-shadow:0 1px 6px rgba(0,0,0,0.05);overflow:hidden;text-decoration:none;transition:all 0.2s;"
               onmouseover="this.style.boxShadow='0 6px 20px rgba(0,0,0,0.1)';this.style.transform='translateY(-2px)';"
               onmouseout="this.style.boxShadow='0 1px 6px rgba(0,0,0,0.05)';this.style.transform='translateY(0)';">
                <div style="position:relative;aspect-ratio:16/9;overflow:hidden;background:#f3f4f6;">
                    @if($video->thumbnail_url)
                    <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}"
                         style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s;"
                         onmouseover="this.style.transform='scale(1.05)';"
                         onmouseout="this.style.transform='scale(1)';">
                    @else
                    <div style="width:100%;height:100%;background:#f3f4f6;display:flex;align-items:center;justify-content:center;">
                        <svg width="32" height="32" fill="#d1d5db" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </div>
                    @endif
                    <div style="position:absolute;inset:0;background:rgba(0,0,0,0.15);display:flex;align-items:center;justify-content:center;">
                        <div style="width:44px;height:44px;border-radius:50%;background:rgba(255,255,255,0.95);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 12px rgba(0,0,0,0.2);">
                            <svg width="18" height="18" fill="#111827" viewBox="0 0 24 24" style="margin-left:3px;"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                    <span style="position:absolute;top:8px;left:8px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;padding:3px 8px;border-radius:999px;background:rgba(0,0,0,0.55);color:#fff;">{{ $video->type_label }}</span>
                </div>
                <div style="padding:14px 16px;">
                    <div style="font-size:13px;font-weight:700;color:#111827;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:6px;">{{ $video->title_localized }}</div>
                    <div style="font-size:12px;color:#9ca3af;">{{ $video->published_at?->format('d M Y') }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ======= DUYURULAR ======= --}}
    @if($announcements->count())
    <section id="duyurular" style="scroll-margin-top:180px;margin-bottom:40px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
            <div style="width:4px;height:24px;border-radius:999px;background:#f97316;flex-shrink:0;"></div>
            <h2 style="font-size:1.2rem;font-weight:900;color:#111827;margin:0;">{{ __('app.company.ann_section') }}</h2>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            @foreach($announcements as $ann)
            <a href="{{ route('announcements.show', $ann) }}"
               style="display:flex;align-items:flex-start;gap:16px;background:#fff;border-radius:16px;border:1px solid #f1f5f9;padding:20px 24px;text-decoration:none;box-shadow:0 1px 6px rgba(0,0,0,0.04);transition:all 0.2s;"
               onmouseover="this.style.borderColor='#fed7aa';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.08)';this.style.transform='translateY(-1px)';"
               onmouseout="this.style.borderColor='#f1f5f9';this.style.boxShadow='0 1px 6px rgba(0,0,0,0.04)';this.style.transform='translateY(0)';">
                <div style="width:40px;height:40px;border-radius:12px;background:#fff7ed;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
                    <svg width="18" height="18" fill="none" stroke="#f97316" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3"/></svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:14px;font-weight:700;color:#111827;line-height:1.4;margin-bottom:6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $ann->title_localized }}</div>
                    @if($ann->description_localized)
                    <div style="font-size:13px;color:#6b7280;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $ann->description_localized }}</div>
                    @endif
                </div>
                <div style="text-align:right;flex-shrink:0;padding-left:8px;">
                    <div style="font-size:12px;color:#9ca3af;white-space:nowrap;">{{ $ann->published_at?->format('d M Y') }}</div>
                    <div style="font-size:12px;font-weight:600;color:#f97316;margin-top:4px;">{{ __('app.company.read_more') }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ======= TÜM İÇERİKLER ======= --}}
    <section id="icerikler" style="scroll-margin-top:180px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
            <div style="width:4px;height:24px;border-radius:999px;background:#f97316;flex-shrink:0;"></div>
            <h2 style="font-size:1.2rem;font-weight:900;color:#111827;margin:0;">{{ __('app.company.all_content') }}</h2>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @forelse($contents as $item)
            @php $itemUrl = $item->type==='announcement' ? route('announcements.show',$item) : route('videos.show',$item); @endphp
            <a href="{{ $itemUrl }}"
               style="display:flex;align-items:center;gap:14px;background:#fff;border-radius:14px;border:1px solid #f1f5f9;padding:14px 18px;text-decoration:none;box-shadow:0 1px 4px rgba(0,0,0,0.04);transition:all 0.15s;"
               onmouseover="this.style.borderColor='#fed7aa';this.style.boxShadow='0 3px 12px rgba(0,0,0,0.07)';"
               onmouseout="this.style.borderColor='#f1f5f9';this.style.boxShadow='0 1px 4px rgba(0,0,0,0.04)';">
                {{-- Thumbnail --}}
                <div style="width:72px;height:50px;border-radius:10px;overflow:hidden;flex-shrink:0;background:#f3f4f6;">
                    @if($item->thumbnail_url)
                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" style="width:100%;height:100%;object-fit:cover;">
                    @elseif($item->type==='announcement')
                        <div style="width:100%;height:100%;background:#fff7ed;display:flex;align-items:center;justify-content:center;">
                            <svg width="20" height="20" fill="none" stroke="#f97316" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                        </div>
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                            <svg width="20" height="20" fill="#d1d5db" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;padding:2px 7px;border-radius:999px;{{ $item->type==='announcement' ? 'background:#f3f4f6;color:#6b7280;' : 'background:#fff7ed;color:#f97316;' }}">{{ $item->type_label }}</span>
                        <span style="font-size:11px;color:#9ca3af;">{{ $item->published_at?->diffForHumans() }}</span>
                    </div>
                    <div style="font-size:13px;font-weight:700;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item->title_localized }}</div>
                </div>
                <svg width="16" height="16" fill="none" stroke="#d1d5db" viewBox="0 0 24 24" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            @empty
            <div style="text-align:center;padding:48px;background:#fff;border-radius:16px;border:2px dashed #e5e7eb;">
                <p style="font-size:14px;color:#9ca3af;margin:0;">{{ __('app.company.no_content') }}</p>
            </div>
            @endforelse
        </div>
        @if($contents->hasMorePages())
        <div style="margin-top:20px;text-align:center;">
            <a href="{{ $contents->nextPageUrl() }}"
               style="display:inline-flex;align-items:center;gap:8px;padding:10px 28px;font-size:13px;font-weight:700;color:#374151;background:#fff;border:2px solid #e5e7eb;border-radius:12px;text-decoration:none;transition:all 0.15s;"
               onmouseover="this.style.borderColor='#f97316';this.style.color='#f97316';"
               onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#374151';">
                {{ __('app.company.load_more') }}
            </a>
        </div>
        @endif
    </section>

</div>

@endsection

@push('scripts')
<script>
// Tab aktif yönetimi
var ctabs = document.querySelectorAll('.ctab');
function setActiveTab(href) {
    ctabs.forEach(function(t) {
        var active = t.getAttribute('data-href') === href;
        t.style.borderBottomColor = active ? '#f97316' : 'transparent';
        t.style.color = active ? '#111827' : '#6b7280';
        if(active) t.classList.add('ctab-active');
        else t.classList.remove('ctab-active');
    });
}
ctabs.forEach(function(link) {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        var href = this.getAttribute('data-href');
        var target = document.querySelector(href);
        if (target) {
            var offset = target.getBoundingClientRect().top + window.scrollY - 180;
            window.scrollTo({ top: offset, behavior: 'smooth' });
        }
        setActiveTab(href);
    });
});
// İlk tab aktif
if(ctabs.length) setActiveTab(ctabs[0].getAttribute('data-href'));
</script>
@endpush
