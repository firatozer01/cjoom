@php $c = $company ?? null; @endphp

<div class="grid grid-cols-2 gap-5">
    <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Şirket Adı *</label>
        <input type="text" name="name" value="{{ old('name', $c?->name) }}" required
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Sektör</label>
        <select name="sector_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
            <option value="">Seçiniz</option>
            @foreach($sectors as $sector)
                <option value="{{ $sector->id }}" @selected(old('sector_id', $c?->sector_id) == $sector->id)>{{ $sector->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kuruluş Yılı</label>
        <input type="number" name="founded_year" value="{{ old('founded_year', $c?->founded_year) }}" min="1800" max="{{ date('Y') }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Ülke</label>
        <select id="country-select" onchange="onLocationCountryChange('admin')"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
            <option value="">Seçiniz...</option>
            @foreach($countries as $co)
                <option value="{{ $co }}" @selected(old('country', $c?->country) === $co)>{{ $co }}</option>
            @endforeach
        </select>
        <input type="hidden" name="country" id="country-hidden" value="{{ old('country', $c?->country) }}">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5" id="city-label-admin">Şehir</label>
        <select id="city-tr-select-admin" disabled
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand hidden">
            <option value="">İl seçin...</option>
        </select>
        <input type="text" id="city-text-admin" value="{{ old('city', $c?->city) }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand"
            placeholder="Şehir adı">
        <input type="hidden" name="city" id="city-hidden-admin" value="{{ old('city', $c?->city) }}">
    </div>
    <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kısa Açıklama</label>
        <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">{{ old('description', $c?->description) }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Web Sitesi</label>
        <input type="url" name="website_url" value="{{ old('website_url', $c?->website_url) }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand" placeholder="https://">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Telefon</label>
        <input type="text" name="phone" value="{{ old('phone', $c?->phone) }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand" placeholder="+90 (212) 000 00 00">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Çalışan Sayısı</label>
        <select name="employee_count" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand">
            <option value="">Seçiniz</option>
            @foreach(['1-10', '11-50', '51-200', '201-500', '501-1000', '1001-5000', '5000+'] as $range)
            <option value="{{ $range }}" @selected(old('employee_count', $c?->employee_count) === $range)>{{ $range }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Markalar</label>
        <input type="text" name="brands" value="{{ old('brands', $c?->brands) }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand" placeholder="Marka A, Marka B">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Ana Tanıtım Videosu (URL)</label>
        <input type="url" name="main_video_url" value="{{ old('main_video_url', $c?->main_video_url) }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand" placeholder="YouTube veya Vimeo">
    </div>
    <div></div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Yetkili Adı-Soyadı</label>
        <input type="text" name="contact_name" value="{{ old('contact_name', $c?->contact_name) }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand" placeholder="Ad Soyad">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Yetkili Ünvanı</label>
        <input type="text" name="contact_title" value="{{ old('contact_title', $c?->contact_title) }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand" placeholder="CEO, Genel Müdür...">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Yetkili Telefon / GSM</label>
        <input type="text" name="contact_phone" value="{{ old('contact_phone', $c?->contact_phone) }}"
            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand" placeholder="+90 (5XX) 000 00 00">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Logo</label>
        @if($c?->logo_url)
        <div class="mb-2"><img src="{{ $c->logo_url }}" alt="Logo" class="h-12 object-contain"></div>
        @endif
        <input type="file" name="logo" accept="image/*"
            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-brand hover:file:bg-orange-100">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kapak Fotoğrafı</label>
        @if($c?->cover_url)
        <div class="mb-2 rounded-lg overflow-hidden border border-gray-200" style="height:60px;"><img src="{{ $c->cover_url }}" alt="Kapak" class="w-full h-full object-cover"></div>
        @endif
        <input type="file" name="cover_image" accept="image/*"
            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-brand hover:file:bg-orange-100">
    </div>
    <div class="col-span-2 border-t border-gray-100 pt-4">
        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Sosyal Medya</p>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">LinkedIn</label>
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $c?->linkedin_url) }}"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50" placeholder="https://linkedin.com/company/...">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">X (Twitter)</label>
                <input type="url" name="twitter_url" value="{{ old('twitter_url', $c?->twitter_url) }}"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50" placeholder="https://x.com/...">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Instagram</label>
                <input type="url" name="instagram_url" value="{{ old('instagram_url', $c?->instagram_url) }}"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50" placeholder="https://instagram.com/...">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Facebook</label>
                <input type="url" name="facebook_url" value="{{ old('facebook_url', $c?->facebook_url) }}"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50" placeholder="https://facebook.com/...">
            </div>
            <div class="col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1">YouTube Kanalı</label>
                <input type="url" name="youtube_channel_url" value="{{ old('youtube_channel_url', $c?->youtube_channel_url) }}"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50" placeholder="https://youtube.com/@kanal">
            </div>
        </div>
    </div>
</div>

@include('components.location-cascade-js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const countrySelect = document.getElementById('country-select');
    const countryHidden = document.getElementById('country-hidden');
    const cityText      = document.getElementById('city-text-admin');
    const cityHidden    = document.getElementById('city-hidden-admin');

    countrySelect.addEventListener('change', function() {
        countryHidden.value = this.value;
    });
    cityText.addEventListener('input', function() {
        cityHidden.value = this.value;
    });

    if (countrySelect.value) onLocationCountryChange('admin');
});
</script>
