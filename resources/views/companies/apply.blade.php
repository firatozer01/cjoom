@extends('layouts.app')

@section('title', 'Şirket Başvurusu')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm text-gray-500 font-medium mb-3 gap-1">
            <a href="{{ route('home') }}" class="hover:text-brand transition-colors">Anasayfa</a>
            <span class="text-gray-300 mx-1">/</span>
            <span class="text-gray-900 font-semibold">Şirket Başvurusu</span>
        </nav>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Şirketinizi Ekleyin</h1>
        <p class="mt-1 text-gray-500 text-sm">Bilgileriniz admin incelemesinden sonra yayınlanacaktır.</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-xl text-sm text-green-700 font-medium">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-xl text-sm text-red-600">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="{{ route('companies.apply.store') }}" method="POST" class="space-y-6" id="apply-form">
            @csrf

            {{-- Şirket Adı --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Şirket Adı <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="Şirket adı">
            </div>

            {{-- Sektör --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Sektör</label>
                <select name="sector_id"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors text-gray-700">
                    <option value="">Seçin...</option>
                    @foreach($sectors as $sector)
                    <option value="{{ $sector->id }}" @selected(old('sector_id') == $sector->id)>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Ülke --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Ülke <span class="text-red-500">*</span></label>
                <select id="country-select" onchange="onLocationCountryChange('apply')"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors text-gray-700">
                    <option value="">Ülke seçin...</option>
                    @foreach($countries as $c)
                    <option value="{{ $c }}" @selected(old('country') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="country" id="country-hidden" value="{{ old('country') }}">
            </div>

            {{-- Şehir / İl --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5" id="city-label-apply">Şehir / İl</label>
                <select id="city-tr-select-apply"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors text-gray-700 hidden">
                    <option value="">İl seçin...</option>
                </select>
                <input type="text" id="city-text-apply" value="{{ old('city') }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="Şehir adı">
                <input type="hidden" name="city" id="city-hidden-apply" value="{{ old('city') }}">
            </div>

            {{-- İlçe (yalnızca Türkiye seçilince) --}}
            <div id="district-row-apply" class="hidden">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">İlçe <span class="text-gray-400 font-normal text-xs">(isteğe bağlı)</span></label>
                <input type="text" name="district" id="district-apply" value="{{ old('district') }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="İlçe adı">
            </div>

            {{-- Kuruluş Yılı & Web Sitesi --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kuruluş Yılı</label>
                    <input type="number" name="founded_year" value="{{ old('founded_year') }}" min="1800" max="{{ date('Y') }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="{{ date('Y') }}">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Web Sitesi</label>
                    <input type="url" name="website_url" value="{{ old('website_url') }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="https://sirketiniz.com">
                </div>
            </div>

            {{-- Telefon & Çalışan Sayısı --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Telefon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="+90 (212) 000 00 00">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Çalışan Sayısı</label>
                    <select name="employee_count"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors text-gray-700">
                        <option value="">Seçin...</option>
                        @foreach(['1-10', '11-50', '51-200', '201-500', '501-1000', '1001-5000', '5000+'] as $range)
                        <option value="{{ $range }}" @selected(old('employee_count') === $range)>{{ $range }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Markalar --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Markalar <span class="text-gray-400 font-normal text-xs">(varsa alt markalar veya ürün markalarınız)</span></label>
                <input type="text" name="brands" value="{{ old('brands') }}"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="Örn: Marka A, Marka B, Marka C">
            </div>

            {{-- Firma / Ürün / Hizmet Tanıtımı --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Firmayı, ürün ve hizmetlerini tanıtın <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors resize-none"
                    placeholder="Şirketinizi, ürün ve hizmetlerinizi kısaca tanıtın...">{{ old('description') }}</textarea>
            </div>

            {{-- Yetkili Bilgileri --}}
            <div class="border border-gray-100 rounded-xl p-5 space-y-4">
                <h3 class="text-sm font-bold text-gray-800">Yetkili Bilgileri</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Yetkili Adı-Soyadı</label>
                        <input type="text" name="contact_name" value="{{ old('contact_name') }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                            placeholder="Ad Soyad">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Yetkili Ünvanı</label>
                        <input type="text" name="contact_title" value="{{ old('contact_title') }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                            placeholder="Örn: CEO, Genel Müdür">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Telefon / GSM</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone') }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="+90 (5XX) 000 00 00">
                </div>
            </div>

            <div class="bg-orange-50 border border-orange-100 rounded-xl p-4 text-sm text-orange-700 flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Başvurunuz admin incelemesinden sonra yayınlanacaktır.</span>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                    class="flex-1 sm:flex-none bg-brand hover:bg-brand-hover text-white font-semibold py-3 px-8 rounded-xl transition-colors shadow-sm text-sm">
                    Başvuruyu Gönder
                </button>
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">Vazgeç</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@include('components.location-cascade-js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const countrySelect = document.getElementById('country-select');
    const countryHidden = document.getElementById('country-hidden');
    const cityText = document.getElementById('city-text-apply');
    const cityHidden = document.getElementById('city-hidden-apply');

    // Sync on change
    countrySelect.addEventListener('change', function() {
        countryHidden.value = this.value;
    });
    cityText.addEventListener('input', function() {
        cityHidden.value = this.value;
    });

    // Trigger cascade if country already set (old() value)
    if (countrySelect.value) onLocationCountryChange('apply');
});
</script>
@endpush
