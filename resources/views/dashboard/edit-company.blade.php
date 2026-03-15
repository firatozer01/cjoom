@extends('layouts.app')

@section('title', 'Şirket Profili Düzenle')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm text-gray-500 font-medium mb-3 gap-1">
            <a href="{{ route('dashboard') }}" class="hover:text-brand transition-colors">Hesabım</a>
            <span class="text-gray-300 mx-1">/</span>
            <span class="text-gray-900 font-semibold">Şirket Düzenle</span>
        </nav>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Şirket Profilini Düzenle</h1>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-xl text-sm text-red-600">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('dashboard.company.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        {{-- Kapak Fotoğrafı --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Kapak & Logo</h2>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kapak Fotoğrafı <span class="text-gray-400 font-normal text-xs">(profil sayfası arka planı)</span></label>
                @if($company->cover_url)
                <div class="mb-3 rounded-xl overflow-hidden border border-gray-200" style="height:120px;">
                    <img src="{{ $company->cover_url }}" alt="Kapak" class="w-full h-full object-cover">
                </div>
                @endif
                <input type="file" name="cover_image" accept="image/*"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-brand hover:file:bg-orange-100 transition-colors">
                <p class="mt-1 text-xs text-gray-400">PNG, JPG — max 5MB. Önerilen: 1400×320px</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Logo</label>
                @if($company->logo_url)
                <div class="mb-3">
                    <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="h-16 object-contain rounded-lg border border-gray-200 p-2">
                </div>
                @endif
                <input type="file" name="logo" accept="image/*"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-brand hover:file:bg-orange-100 transition-colors">
                <p class="mt-1 text-xs text-gray-400">PNG, JPG, SVG — max 2MB</p>
            </div>
        </div>

        {{-- Temel Bilgiler --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Temel Bilgiler</h2>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Şirket Adı <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $company->name) }}" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sektör</label>
                <select name="sector_id"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors text-gray-700">
                    <option value="">Seçin...</option>
                    @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}" @selected(old('sector_id', $company->sector_id) == $sector->id)>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kuruluş Yılı</label>
                    <input type="number" name="founded_year" value="{{ old('founded_year', $company->founded_year) }}" min="1800" max="{{ date('Y') }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Çalışan Sayısı</label>
                    <select name="employee_count"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors text-gray-700">
                        <option value="">Seçin...</option>
                        @foreach(['1-10', '11-50', '51-200', '201-500', '501-1000', '1001-5000', '5000+'] as $range)
                        <option value="{{ $range }}" @selected(old('employee_count', $company->employee_count) === $range)>{{ $range }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ülke</label>
                <select id="country-select" onchange="onLocationCountryChange('edit'); document.getElementById('country-hidden-edit').value=this.value;"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors text-gray-700">
                    <option value="">Ülke seçin...</option>
                    @foreach($countries as $c)
                    <option value="{{ $c }}" @selected(old('country', $company->country) === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="country" id="country-hidden-edit" value="{{ old('country', $company->country) }}">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" id="city-label-edit">Şehir / İl</label>
                <select id="city-tr-select-edit" disabled
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors text-gray-700 hidden">
                    <option value="">İl seçin...</option>
                </select>
                <input type="text" id="city-text-edit" value="{{ old('city', $company->city) }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="Şehir adı" oninput="document.getElementById('city-hidden-edit').value=this.value">
                <input type="hidden" name="city" id="city-hidden-edit" value="{{ old('city', $company->city) }}">
            </div>

            <div id="district-row-edit" class="hidden">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">İlçe <span class="text-gray-400 font-normal text-xs">(isteğe bağlı)</span></label>
                <input type="text" name="district" value="{{ old('district', $company->district ?? '') }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="İlçe adı">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Web Sitesi</label>
                    <input type="url" name="website_url" value="{{ old('website_url', $company->website_url) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="https://sirketiniz.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Telefon</label>
                    <input type="text" name="phone" value="{{ old('phone', $company->phone) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="+90 (212) 000 00 00">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('app.dashboard.brands_tr') }} <span class="text-gray-400 font-normal text-xs">(varsa alt markalar)</span></label>
                <input type="text" name="brands" value="{{ old('brands', $company->brands) }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="Marka A, Marka B">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('app.dashboard.brands_en') }} <span class="text-gray-400 font-normal text-xs">— {{ __('app.dashboard.optional') }}</span></label>
                <input type="text" name="brands_en" value="{{ old('brands_en', $company->brands_en) }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="Brand A, Brand B">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('app.dashboard.description_tr') }}</label>
                <textarea name="description" rows="5"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors resize-none">{{ old('description', $company->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">{{ __('app.dashboard.description_en') }} <span class="text-gray-400 font-normal text-xs">— {{ __('app.dashboard.optional') }}</span></label>
                <textarea name="description_en" rows="5"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors resize-none"
                    placeholder="{{ __('app.dashboard.description_en_placeholder') }}">{{ old('description_en', $company->description_en) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ana Tanıtım Videosu (YouTube / Vimeo URL)</label>
                <input type="url" name="main_video_url" value="{{ old('main_video_url', $company->main_video_url) }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="https://youtube.com/watch?v=...">
                <p class="mt-1 text-xs text-gray-400">Şirket profilinde öne çıkan tanıtım videosu.</p>
            </div>
        </div>

        {{-- Sosyal Medya --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Sosyal Medya</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" style="color:#0077b5;"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        LinkedIn
                    </label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $company->linkedin_url) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="https://linkedin.com/company/...">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-gray-900" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.748l7.73-8.835L1.254 2.25H8.08l4.264 5.637L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/></svg>
                        X (Twitter)
                    </label>
                    <input type="url" name="twitter_url" value="{{ old('twitter_url', $company->twitter_url) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="https://x.com/...">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" style="color:#E1306C;"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        Instagram
                    </label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $company->instagram_url) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="https://instagram.com/...">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" style="color:#1877F2;"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $company->facebook_url) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="https://facebook.com/...">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" style="color:#FF0000;"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        YouTube Kanalı
                    </label>
                    <input type="url" name="youtube_channel_url" value="{{ old('youtube_channel_url', $company->youtube_channel_url) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="https://youtube.com/@kanal">
                </div>
            </div>
        </div>

        {{-- Yetkili Bilgileri --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h2 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Yetkili Bilgileri <span class="text-xs text-gray-400 font-normal">(herkese görünmez)</span></h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Yetkili Adı-Soyadı</label>
                    <input type="text" name="contact_name" value="{{ old('contact_name', $company->contact_name) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="Ad Soyad">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Yetkili Ünvanı</label>
                    <input type="text" name="contact_title" value="{{ old('contact_title', $company->contact_title) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="CEO, Genel Müdür...">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Telefon / GSM</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $company->contact_phone) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="+90 (5XX) 000 00 00">
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                class="flex-1 sm:flex-none bg-brand hover:bg-brand-hover text-white font-semibold py-3 px-8 rounded-xl transition-colors shadow-sm text-sm">
                Değişiklikleri Kaydet
            </button>
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">Vazgeç</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@include('components.location-cascade-js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const country = document.getElementById('country-select').value;
    if (country) onLocationCountryChange('edit');
    document.getElementById('city-text-edit').addEventListener('input', function() {
        document.getElementById('city-hidden-edit').value = this.value;
    });
});
</script>
@endpush
