@extends('layouts.app')

@section('title', __('app.companies.title'))

@section('content')

<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm text-gray-500 font-medium mb-4">
            <a href="{{ route('home') }}" class="hover:text-brand transition-colors">{{ __('app.companies.home') }}</a>
            <span class="mx-3 text-gray-300">/</span>
            <span class="text-gray-900 font-semibold">{{ __('app.companies.all_listings') }}</span>
        </nav>
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ __('app.companies.title') }}</h1>
            <span class="text-sm text-gray-500">{{ str_replace(':count', $companies->total(), __('app.companies.count')) }}</span>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row gap-8 items-start w-full">

    {{-- Filtre Paneli --}}
    <div class="w-full md:w-72 flex-shrink-0">
        <form action="{{ route('companies.index') }}" method="GET" id="filter-form">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                {{-- Anahtar Kelime --}}
                <div class="p-4">
                    <div class="flex items-center gap-2 border border-gray-200 rounded-full bg-gray-50 px-4 focus-within:ring-2 focus-within:ring-orange-200 focus-within:border-brand transition-colors">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="q" value="{{ request('q') }}"
                            class="flex-1 py-3 text-sm text-gray-700 placeholder-gray-400 bg-transparent focus:outline-none"
                            placeholder="Anahtar kelime">
                    </div>
                </div>

                <div class="divide-y divide-gray-100 border-t border-gray-100">

                    {{-- Sektör --}}
                    <div class="p-4">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#fff3e8;">
                                <svg class="w-5 h-5" style="color:#f97316;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </div>
                            <span class="text-sm font-bold text-gray-800">{{ __('app.companies.sector') }}</span>
                        </div>
                        <select name="sektor" onchange="this.form.submit()" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-700 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand transition-colors">
                            <option value="">{{ __('app.companies.all_sectors') }}</option>
                            @foreach($sectors as $sector)
                                <option value="{{ $sector->slug }}" @selected(request('sektor') === $sector->slug)>{{ $sector->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Ülke --}}
                    <div class="p-4">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#fff3e8;">
                                <svg class="w-5 h-5" style="color:#f97316;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="text-sm font-bold text-gray-800">{{ __('app.companies.country') }}</span>
                        </div>
                        <select id="filter-country-select" onchange="onFilterCountryChange()"
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-700 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand transition-colors">
                            <option value="">{{ __('app.companies.all_countries') }}</option>
                            @foreach($countries as $c)
                                <option value="{{ $c }}" @selected(request('ulke') === $c)>{{ $c }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="ulke" id="filter-country-hidden" value="{{ request('ulke') }}">
                    </div>

                    {{-- Şehir --}}
                    <div class="p-4">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#fff3e8;">
                                <svg class="w-5 h-5" style="color:#f97316;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <span class="text-sm font-bold text-gray-800" id="filter-city-label">{{ __('app.companies.city') }}</span>
                        </div>
                        <select id="filter-city-tr-select"
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-700 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand transition-colors hidden">
                            <option value="">{{ __('app.companies.city_select') }}</option>
                        </select>
                        <input type="text" id="filter-city-text" value="{{ request('sehir') }}"
                            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-700 bg-gray-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand transition-colors"
                            placeholder="{{ __('app.companies.city_any') }}">
                        <input type="hidden" name="sehir" id="filter-city-hidden" value="{{ request('sehir') }}">
                    </div>

                    {{-- Kuruluş Yılı --}}
                    <div class="p-4">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#fff3e8;">
                                <svg class="w-5 h-5" style="color:#f97316;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <span class="text-sm font-bold text-gray-800">{{ __('app.companies.founded_year') }}</span>
                        </div>
                        <div class="flex gap-2 items-center">
                            <input type="number" name="yil_min" value="{{ request('yil_min') }}" min="1800" max="{{ date('Y') }}"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-700 bg-gray-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand transition-colors"
                                placeholder="1990">
                            <span class="text-gray-400 text-sm font-bold flex-shrink-0">—</span>
                            <input type="number" name="yil_max" value="{{ request('yil_max') }}" min="1800" max="{{ date('Y') }}"
                                class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-700 bg-gray-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand transition-colors"
                                placeholder="{{ date('Y') }}">
                        </div>
                    </div>

                    {{-- Doğrulanmış --}}
                    <div class="p-4">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#fff3e8;">
                                <svg class="w-5 h-5" style="color:#f97316;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="flex-1 text-sm font-bold text-gray-800">{{ __('app.companies.verified_only') }}</span>
                            <div class="relative flex-shrink-0">
                                <input type="checkbox" name="dogrulandi" value="1" @checked(request('dogrulandi')) class="sr-only peer" onchange="this.form.submit()">
                                <div class="w-11 h-6 bg-gray-200 peer-checked:bg-brand rounded-full transition-colors duration-200"></div>
                                <div class="absolute top-1 left-1 w-4 h-4 bg-white rounded-full shadow transition-transform duration-200 peer-checked:translate-x-5"></div>
                            </div>
                        </label>
                    </div>

                </div>

                {{-- Filtrele + Temizle --}}
                <div class="p-4 pt-2 space-y-2">
                    <button type="submit" class="w-full font-bold py-3 rounded-xl transition-opacity text-sm text-white hover:opacity-90" style="background:#f97316;">
                        {{ __('app.companies.filter') }}
                    </button>
                    @if(request()->hasAny(['q','sehir','sektor','ulke','yil_min','yil_max','dogrulandi']))
                    <a href="{{ route('companies.index') }}" class="block w-full text-center py-2.5 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition-colors border border-gray-200">
                        {{ __('app.companies.clear_filters') }}
                    </a>
                    @endif
                </div>

            </div>
        </form>
    </div>

    {{-- Şirket Listesi --}}
    <div class="flex-grow">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @forelse($companies as $company)
            <div class="bg-white border border-gray-200 rounded-xl p-6 flex flex-col hover:border-orange-300 hover:shadow-lg transition-all group">
                <div class="flex items-center mb-4 gap-4">
                    <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform flex-shrink-0">
                        @if($company->logo_url)
                            <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="max-w-full max-h-full object-contain p-1">
                        @else
                            <span class="text-2xl font-black text-gray-400">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $company->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $company->sector?->name ?? '—' }}</p>
                    </div>
                </div>
                @if($company->description_localized)
                <p class="text-sm text-gray-600 mb-6 line-clamp-2 leading-relaxed">{{ $company->description_localized }}</p>
                @else
                <div class="mb-6"></div>
                @endif
                <div class="mt-auto flex items-center justify-between border-t border-gray-50 pt-4">
                    <span class="text-xs font-medium text-gray-400 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        {{ $company->city }}{{ $company->country ? ', ' . $company->country : '' }}
                    </span>
                    <a href="{{ route('companies.show', $company) }}" class="bg-orange-50 text-brand text-xs font-bold px-5 py-2.5 rounded-lg hover:bg-brand hover:text-white transition-colors">
                        {{ __('app.companies.view_profile') }}
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center text-gray-400 py-20">{{ __('app.companies.no_results') }}</div>
            @endforelse
        </div>

        <div class="mt-10">{{ $companies->links() }}</div>
    </div>

</div>
@endsection

@push('scripts')
@include('components.location-cascade-js')
<script>
function toggleAccordion(btn) {
    const accordion = btn.closest('.filter-accordion');
    const body = accordion.querySelector('.accordion-body');
    const chevron = btn.querySelector('.chevron');
    body.classList.toggle('hidden');
    chevron.classList.toggle('rotate-180');
}

const filterCityHidden  = document.getElementById('filter-city-hidden');
const filterCityText    = document.getElementById('filter-city-text');
const filterCityTr      = document.getElementById('filter-city-tr-select');
const filterCityLabel   = document.getElementById('filter-city-label');
const filterCountryHidden = document.getElementById('filter-country-hidden');
const filterCountrySelect = document.getElementById('filter-country-select');

function onFilterCountryChange() {
    const country = filterCountrySelect.value;
    filterCountryHidden.value = country;

    if (country === 'Türkiye') {
        if (filterCityTr.options.length <= 1) {
            const currentCity = filterCityHidden.value;
            TR_CITIES.forEach(function(city) {
                const opt = document.createElement('option');
                opt.value = city;
                opt.textContent = city;
                if (city === currentCity) opt.selected = true;
                filterCityTr.appendChild(opt);
            });
        }
        filterCityTr.classList.remove('hidden');
        filterCityText.classList.add('hidden');
        filterCityLabel.textContent = 'İl';
        filterCityTr.onchange = function() { filterCityHidden.value = this.value; };
        if (filterCityTr.value) filterCityHidden.value = filterCityTr.value;
    } else {
        filterCityTr.classList.add('hidden');
        filterCityText.classList.remove('hidden');
        filterCityLabel.textContent = 'Şehir';
        filterCityHidden.value = filterCityText.value;
    }
}

filterCityText.addEventListener('input', function() { filterCityHidden.value = this.value; });

// Init on page load
document.addEventListener('DOMContentLoaded', function() {
    if (filterCountrySelect.value) onFilterCountryChange();
});
</script>
@endpush
