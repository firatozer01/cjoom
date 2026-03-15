@extends('layouts.admin')
@section('title', 'Site Ayarları')

@section('admin-content')
<div class="p-8 max-w-3xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Site Ayarları</h1>

    @if(session('success'))
    <div class="mb-6 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')

        {{-- Genel --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">
            <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Genel</h2>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Site Adı</label>
                <input type="text" name="site_name" value="{{ $settings['site_name'] ?? config('app.name') }}"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Google Analytics ID <span class="text-gray-400 font-normal">(G-XXXXXXXXXX)</span></label>
                <input type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}"
                    placeholder="G-XXXXXXXXXX"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
            </div>
        </div>

        {{-- Hero İçerik --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">
            <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Hero Başlık & Açıklama</h2>

            {{-- TR --}}
            <div class="pb-4 border-b border-gray-50">
                <p class="text-xs font-bold text-orange-500 uppercase tracking-wider mb-3">🇹🇷 Türkçe</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ana Başlık <span class="text-gray-400 font-normal">(1. satır)</span></label>
                        <input type="text" name="hero_title_1" value="{{ $settings['hero_title_1'] ?? 'Şirketleri Resmi Videolarıyla' }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ana Başlık <span class="text-gray-400 font-normal">(2. satır — turuncu)</span></label>
                        <input type="text" name="hero_title_2" value="{{ $settings['hero_title_2'] ?? 'Hemen Keşfedin' }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Açıklama Metni</label>
                        <textarea name="hero_description" rows="3"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand resize-none">{{ $settings['hero_description'] ?? 'Kurumsal tanıtım videoları, CEO röportajları ve en son duyurular. Yorum yok, beğeni yok, sadece markaların kendi sesinden saf iş dünyası.' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- EN --}}
            <div>
                <p class="text-xs font-bold text-blue-500 uppercase tracking-wider mb-3">🇬🇧 English</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Main Title <span class="text-gray-400 font-normal">(line 1)</span></label>
                        <input type="text" name="hero_title_1_en" value="{{ $settings['hero_title_1_en'] ?? 'Discover Companies' }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand"
                            placeholder="Discover Companies">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Main Title <span class="text-gray-400 font-normal">(line 2 — orange)</span></label>
                        <input type="text" name="hero_title_2_en" value="{{ $settings['hero_title_2_en'] ?? 'Through Official Videos' }}"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand"
                            placeholder="Through Official Videos">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description Text</label>
                        <textarea name="hero_description_en" rows="3"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand resize-none"
                            placeholder="Corporate videos, CEO interviews and the latest announcements. No comments, no likes — just pure business from the brands themselves.">{{ $settings['hero_description_en'] ?? 'Corporate videos, CEO interviews and the latest announcements. No comments, no likes — just pure business from the brands themselves.' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Logo & Favicon --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">
            <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Logo & Favicon</h2>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Site Logosu</label>
                    @if(!empty($settings['site_logo']))
                    <div class="mb-3 p-3 bg-gray-50 rounded-xl border border-gray-200 inline-block">
                        <img src="{{ Storage::url($settings['site_logo']) }}" alt="Logo" class="h-10 object-contain">
                    </div>
                    @endif
                    <input type="file" name="site_logo" accept="image/*"
                        class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-brand hover:file:bg-orange-100">
                    <p class="text-xs text-gray-400 mt-1">PNG, SVG, JPG — max 2MB</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Favicon</label>
                    @if(!empty($settings['site_favicon']))
                    <div class="mb-3 p-3 bg-gray-50 rounded-xl border border-gray-200 inline-block">
                        <img src="{{ Storage::url($settings['site_favicon']) }}" alt="Favicon" class="h-8 w-8 object-contain">
                    </div>
                    @endif
                    <input type="file" name="site_favicon" accept=".png,.ico,.jpg"
                        class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-brand hover:file:bg-orange-100">
                    <p class="text-xs text-gray-400 mt-1">PNG veya ICO — max 512KB</p>
                </div>
            </div>
        </div>

        {{-- Hero Arkaplanı --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-6 space-y-5">
            <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Ana Sayfa Hero Arkaplanı</h2>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Arkaplan Türü</label>
                <div class="flex gap-4">
                    @foreach(['none' => 'Varsayılan (nokta desen)', 'image' => 'Görsel URL', 'video' => 'YouTube Video'] as $val => $label)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="hero_bg_type" value="{{ $val }}"
                            {{ ($settings['hero_bg_type'] ?? 'none') === $val ? 'checked' : '' }}
                            class="accent-orange-500" onchange="toggleHeroBgInput()">
                        <span class="text-sm text-gray-700">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div id="hero-bg-value-row" class="{{ ($settings['hero_bg_type'] ?? 'none') === 'none' ? 'hidden' : '' }}">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" id="hero-bg-label">
                    {{ ($settings['hero_bg_type'] ?? '') === 'video' ? 'YouTube URL' : 'Görsel URL' }}
                </label>
                <input type="text" name="hero_bg_value" value="{{ $settings['hero_bg_value'] ?? '' }}"
                    id="hero-bg-value"
                    placeholder="https://..."
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
                <p class="text-xs text-gray-400 mt-1" id="hero-bg-hint">Görsel için tam URL girin (https://...)</p>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 rounded-xl text-sm font-bold text-white hover:opacity-90 transition-opacity" style="background:#f97316;">
                Ayarları Kaydet
            </button>
        </div>
    </form>
</div>

<script>
function toggleHeroBgInput() {
    const type = document.querySelector('input[name="hero_bg_type"]:checked').value;
    const row = document.getElementById('hero-bg-value-row');
    const label = document.getElementById('hero-bg-label');
    const hint = document.getElementById('hero-bg-hint');
    row.classList.toggle('hidden', type === 'none');
    if (type === 'video') {
        label.textContent = 'YouTube Video URL';
        hint.textContent = 'Örn: https://www.youtube.com/watch?v=XXXXXXXXXXX';
    } else {
        label.textContent = 'Görsel URL';
        hint.textContent = 'Tam görsel URL\'si girin (https://...)';
    }
}
</script>
@endsection

