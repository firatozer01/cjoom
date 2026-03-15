@extends('layouts.app')

@section('title', 'İçerik Ekle')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
.ql-toolbar.ql-snow { border-radius: 12px 12px 0 0; border-color: #e5e7eb !important; background: #f9fafb; padding: 10px 12px; }
.ql-container.ql-snow { border-radius: 0 0 12px 12px; border-color: #e5e7eb !important; background: white; font-size: 14px; font-family: 'Inter', sans-serif; }
.ql-editor { min-height: 220px; line-height: 1.7; color: #374151; }
.ql-editor.ql-blank::before { color: #9ca3af; font-style: normal; }
.ql-snow .ql-stroke { stroke: #6b7280; }
.ql-snow .ql-fill { fill: #6b7280; }
.ql-snow .ql-picker { color: #6b7280; }
.type-card input:checked ~ .type-label { border-color: #f97316; background: #fff7ed; }
.type-card input:checked ~ .type-label .type-icon { color: #f97316; }
.type-card input:checked ~ .type-label .type-text { color: #f97316; }
</style>
@endpush

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm text-gray-500 font-medium mb-3 gap-1">
            <a href="{{ route('dashboard') }}" class="hover:text-brand transition-colors">Hesabım</a>
            <span class="text-gray-300 mx-1">/</span>
            <span class="text-gray-900 font-semibold">İçerik Ekle</span>
        </nav>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Yeni İçerik Ekle</h1>
                <p class="mt-1 text-gray-500 text-sm">{{ $company->name }} adına yayınlanacak</p>
            </div>
            <div class="flex items-center gap-2 bg-orange-50 border border-orange-100 px-4 py-2 rounded-xl">
                @if($company->logo_url)
                    <img src="{{ $company->logo_url }}" class="w-6 h-6 object-contain" alt="">
                @else
                    <div class="w-6 h-6 bg-brand rounded flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr($company->name,0,1)) }}</div>
                @endif
                <span class="text-sm font-semibold text-gray-700">{{ $company->name }}</span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-xl text-sm text-red-600">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('dashboard.content.store') }}" method="POST" id="content-form">
        @csrf

        {{-- 1. İçerik Tipi --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">İçerik Türü</h2>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                @php
                $types = [
                    'video'        => ['label' => 'Tanıtım Videosu', 'desc' => 'Kurumsal tanıtım', 'svg' => '<path d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                    'interview'    => ['label' => 'CEO Röportajı',   'desc' => 'Yönetici röportajı', 'svg' => '<path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                    'launch'       => ['label' => 'Ürün Lansmanı',   'desc' => 'Yeni ürün/hizmet', 'svg' => '<path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                    'culture'      => ['label' => 'Kurum Kültürü',   'desc' => 'Şirket yaşamı', 'svg' => '<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                    'announcement' => ['label' => 'Şirket Duyurusu', 'desc' => 'Haber & duyuru', 'svg' => '<path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                ];
                @endphp
                @foreach($types as $val => $info)
                <label class="type-card cursor-pointer">
                    <input type="radio" name="type" value="{{ $val }}" class="sr-only" @checked(old('type','video') === $val) onchange="onTypeChange()">
                    <div class="type-label border-2 border-gray-200 rounded-xl p-3 text-center hover:border-gray-300 transition-all h-full flex flex-col items-center justify-center gap-1.5">
                        <svg class="type-icon w-6 h-6 text-gray-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $info['svg'] !!}</svg>
                        <span class="type-text text-xs font-bold text-gray-700 transition-colors leading-tight">{{ $info['label'] }}</span>
                        <span class="text-[10px] text-gray-400 leading-tight">{{ $info['desc'] }}</span>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        {{-- 2. Temel Bilgiler --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Temel Bilgiler</h2>
            <div class="space-y-4">
                {{-- TR Başlık --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Başlık (Türkçe) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" required maxlength="191"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="İçeriğin başlığını girin...">
                </div>
                {{-- EN Başlık --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Title (English)
                        <span class="text-xs font-normal text-gray-400 ml-1">— {{ __('app.dashboard.optional') }}</span>
                    </label>
                    <input type="text" name="title_en" value="{{ old('title_en') }}" maxlength="191"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="{{ __('app.dashboard.title_en_placeholder') }}">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Yayın Tarihi</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors">
                </div>
            </div>
        </div>

        {{-- 3. Video Alanları (duyuru değilse görünür) --}}
        <div id="video-fields" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Video</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Video URL <span class="text-gray-400 font-normal text-xs">(YouTube veya Vimeo)</span></label>
                    <input type="url" name="video_url" id="video-url-input" value="{{ old('video_url') }}"
                        oninput="onVideoUrlChange(this.value)"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                        placeholder="https://www.youtube.com/watch?v=...">
                </div>

                {{-- Video Önizleme --}}
                <div id="video-preview" class="hidden">
                    <div class="aspect-video w-full max-w-lg rounded-xl overflow-hidden border border-gray-200 bg-black">
                        <iframe id="video-preview-iframe" src="" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Küçük Resim (Thumbnail) URL
                        <span class="text-gray-400 font-normal text-xs">— YouTube'dan otomatik alınır</span>
                    </label>
                    <div class="flex gap-3">
                        <input type="url" name="thumbnail_url" id="thumbnail-input" value="{{ old('thumbnail_url') }}"
                            class="flex-1 px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                            placeholder="https://...">
                        <div id="thumbnail-preview" class="hidden w-20 h-14 rounded-lg overflow-hidden border border-gray-200 flex-shrink-0">
                            <img id="thumbnail-img" src="" class="w-full h-full object-cover" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. İçerik / Açıklama --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">{{ __('app.dashboard.tr_content') }}</h2>
            <p class="text-xs text-gray-400 mb-4">Türkçe içerik zorunludur. İngilizce boş bırakılırsa Türkçe gösterilir.</p>
            <div id="quill-editor">{!! old('description') !!}</div>
            <textarea name="description" id="description-hidden" class="hidden">{{ old('description') }}</textarea>
        </div>

        {{-- 4b. İngilizce Açıklama --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">{{ __('app.dashboard.en_content') }}</h2>
            <p class="text-xs text-gray-400 mb-4">Optional. If left empty, Turkish content will be shown to English visitors.</p>
            <div id="quill-editor-en">{!! old('description_en') !!}</div>
            <textarea name="description_en" id="description-en-hidden" class="hidden">{{ old('description_en') }}</textarea>
        </div>

        {{-- Submit --}}
        <div class="flex items-center gap-4">
            <button type="submit" id="submit-btn"
                class="bg-brand hover:bg-brand-hover text-white font-semibold py-3.5 px-10 rounded-xl transition-colors shadow-sm text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                İçeriği Yayınla
            </button>
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">Vazgeç</a>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
var toolbarOptions = [
    [{ 'header': [1, 2, 3, false] }],
    ['bold', 'italic', 'underline', 'strike'],
    ['blockquote'],
    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
    [{ 'indent': '-1' }, { 'indent': '+1' }],
    ['link'],
    [{ 'color': [] }, { 'background': [] }],
    ['clean']
];

// TR Quill Editor
var quill = new Quill('#quill-editor', {
    theme: 'snow',
    placeholder: 'İçeriğinizi buraya yazın... Başlıklar, listeler, bağlantılar ekleyebilirsiniz.',
    modules: { toolbar: toolbarOptions }
});

// EN Quill Editor
var quillEn = new Quill('#quill-editor-en', {
    theme: 'snow',
    placeholder: 'Write your content in English here...',
    modules: { toolbar: toolbarOptions }
});

// Form submit: Quill içeriğini hidden textarea'ya yaz
document.getElementById('content-form').addEventListener('submit', function() {
    document.getElementById('description-hidden').value = quill.root.innerHTML;
    document.getElementById('description-en-hidden').value = quillEn.root.innerHTML;
});

// Tip değişince video alanlarını göster/gizle
function onTypeChange() {
    var type = document.querySelector('input[name="type"]:checked')?.value;
    document.getElementById('video-fields').style.display = type === 'announcement' ? 'none' : 'block';
}
document.addEventListener('DOMContentLoaded', onTypeChange);

// YouTube/Vimeo URL değişince önizleme
function onVideoUrlChange(url) {
    var ytMatch = url.match(/(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
    var vimeoMatch = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);

    var previewDiv = document.getElementById('video-preview');
    var iframe = document.getElementById('video-preview-iframe');
    var thumbInput = document.getElementById('thumbnail-input');
    var thumbPreview = document.getElementById('thumbnail-preview');
    var thumbImg = document.getElementById('thumbnail-img');

    if (ytMatch) {
        var ytId = ytMatch[1];
        iframe.src = 'https://www.youtube.com/embed/' + ytId + '?rel=0&modestbranding=1';
        previewDiv.classList.remove('hidden');

        // Otomatik thumbnail
        if (!thumbInput.value) {
            var thumbUrl = 'https://img.youtube.com/vi/' + ytId + '/hqdefault.jpg';
            thumbInput.value = thumbUrl;
            thumbImg.src = thumbUrl;
            thumbPreview.classList.remove('hidden');
        }
    } else if (vimeoMatch) {
        iframe.src = 'https://player.vimeo.com/video/' + vimeoMatch[1] + '?color=f97316';
        previewDiv.classList.remove('hidden');
    } else {
        previewDiv.classList.add('hidden');
        iframe.src = '';
    }
}

// Thumbnail input değişince preview güncelle
document.getElementById('thumbnail-input').addEventListener('input', function() {
    if (this.value) {
        document.getElementById('thumbnail-img').src = this.value;
        document.getElementById('thumbnail-preview').classList.remove('hidden');
    } else {
        document.getElementById('thumbnail-preview').classList.add('hidden');
    }
});

// Sayfa yüklenince mevcut değerleri işle
document.addEventListener('DOMContentLoaded', function() {
    var existingUrl = document.getElementById('video-url-input').value;
    if (existingUrl) onVideoUrlChange(existingUrl);

    var existingThumb = document.getElementById('thumbnail-input').value;
    if (existingThumb) {
        document.getElementById('thumbnail-img').src = existingThumb;
        document.getElementById('thumbnail-preview').classList.remove('hidden');
    }
});
</script>
@endpush
