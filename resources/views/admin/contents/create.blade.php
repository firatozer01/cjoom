@extends('layouts.admin')

@section('title', 'Yeni İçerik')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
.ql-toolbar.ql-snow { border-radius: 12px 12px 0 0; border-color: #e5e7eb !important; background: #f9fafb; padding: 10px 12px; }
.ql-container.ql-snow { border-radius: 0 0 12px 12px; border-color: #e5e7eb !important; background: white; font-size: 14px; font-family: 'Inter', sans-serif; }
.ql-editor { min-height: 220px; line-height: 1.7; color: #374151; }
.ql-editor.ql-blank::before { color: #9ca3af; font-style: normal; }
</style>
@endpush

@section('admin-content')
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.contents.index') }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-2xl font-extrabold text-gray-900">Yeni İçerik Ekle</h1>
</div>

@if($errors->any())
<div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-xl text-sm text-red-600">
    <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form action="{{ route('admin.contents.store') }}" method="POST" id="admin-content-form">
    @csrf

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Sol: Ana Alanlar --}}
        <div class="xl:col-span-2 space-y-5">

            {{-- İçerik Türü --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">İçerik Türü</h2>
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                    @php
                    $types = [
                        'video'        => ['label' => 'Tanıtım', 'svg' => '<path d="M15 10l4.553-2.069A1 1 0 0121 8.87v6.26a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                        'interview'    => ['label' => 'Röportaj', 'svg' => '<path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                        'launch'       => ['label' => 'Lansman',  'svg' => '<path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                        'culture'      => ['label' => 'Kültür',   'svg' => '<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                        'announcement' => ['label' => 'Duyuru',   'svg' => '<path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>'],
                    ];
                    @endphp
                    @foreach($types as $val => $info)
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="{{ $val }}" class="sr-only peer" @checked(old('type','video') === $val) onchange="onAdminTypeChange()">
                        <div class="border-2 border-gray-200 rounded-xl p-2.5 text-center peer-checked:border-brand peer-checked:bg-orange-50 hover:border-gray-300 transition-all">
                            <svg class="w-5 h-5 mx-auto mb-1 text-gray-400 peer-checked:text-brand transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $info['svg'] !!}</svg>
                            <span class="text-[11px] font-bold text-gray-600 peer-checked:text-brand">{{ $info['label'] }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Başlık --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Başlık</h2>
                <input type="text" name="title" value="{{ old('title') }}" required maxlength="191"
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                    placeholder="İçerik başlığını girin...">
            </div>

            {{-- Video Alanları --}}
            <div id="admin-video-fields" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Video</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Video URL <span class="text-gray-400 font-normal text-xs">(YouTube veya Vimeo)</span></label>
                        <input type="url" name="video_url" id="admin-video-url" value="{{ old('video_url') }}"
                            oninput="onAdminVideoUrl(this.value)"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                            placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                    <div id="admin-video-preview" class="hidden">
                        <div class="aspect-video w-full max-w-md rounded-xl overflow-hidden border border-gray-200 bg-black">
                            <iframe id="admin-preview-iframe" src="" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Thumbnail URL <span class="text-gray-400 font-normal text-xs">— YouTube'dan otomatik</span></label>
                        <div class="flex gap-3">
                            <input type="url" name="thumbnail_url" id="admin-thumb-input" value="{{ old('thumbnail_url') }}"
                                class="flex-1 px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand bg-gray-50 focus:bg-white transition-colors"
                                placeholder="https://...">
                            <div id="admin-thumb-preview" class="hidden w-20 h-14 rounded-lg overflow-hidden border border-gray-200 flex-shrink-0">
                                <img id="admin-thumb-img" src="" class="w-full h-full object-cover" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- İçerik & Açıklama --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">İçerik & Açıklama</h2>
                <div id="admin-quill-editor">{!! old('description') !!}</div>
                <textarea name="description" id="admin-description-hidden" class="hidden">{{ old('description') }}</textarea>
            </div>

        </div>

        {{-- Sağ: Ayarlar --}}
        <div class="space-y-5">

            {{-- Yayın Ayarları --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Yayın Ayarları</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Şirket <span class="text-red-500">*</span></label>
                        <select name="company_id" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand transition-colors">
                            <option value="">Seçiniz...</option>
                            @foreach($companies as $co)
                            <option value="{{ $co->id }}" @selected(old('company_id') == $co->id)>{{ $co->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Yayın Tarihi & Saati</label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-brand transition-colors">
                    </div>
                </div>
            </div>

            {{-- Kaydet Butonu --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <button type="submit" class="w-full bg-brand hover:bg-brand-hover text-white font-semibold py-3 px-6 rounded-xl transition-colors shadow-sm text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    İçeriği Yayınla
                </button>
                <a href="{{ route('admin.contents.index') }}" class="block text-center mt-3 text-sm text-gray-400 hover:text-gray-600 transition-colors">İptal</a>
            </div>

        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
var quill = new Quill('#admin-quill-editor', {
    theme: 'snow',
    placeholder: 'İçerik açıklamasını buraya yazın...',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote'],
            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
            ['link'],
            [{ 'color': [] }],
            ['clean']
        ]
    }
});

document.getElementById('admin-content-form').addEventListener('submit', function() {
    document.getElementById('admin-description-hidden').value = quill.root.innerHTML;
});

function onAdminTypeChange() {
    var type = document.querySelector('input[name="type"]:checked')?.value;
    document.getElementById('admin-video-fields').style.display = type === 'announcement' ? 'none' : 'block';
}
document.addEventListener('DOMContentLoaded', onAdminTypeChange);

function onAdminVideoUrl(url) {
    var ytMatch = url.match(/(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
    var vimeoMatch = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);
    var iframe = document.getElementById('admin-preview-iframe');
    var preview = document.getElementById('admin-video-preview');
    var thumbInput = document.getElementById('admin-thumb-input');
    var thumbPreview = document.getElementById('admin-thumb-preview');
    var thumbImg = document.getElementById('admin-thumb-img');

    if (ytMatch) {
        iframe.src = 'https://www.youtube.com/embed/' + ytMatch[1] + '?rel=0&modestbranding=1';
        preview.classList.remove('hidden');
        if (!thumbInput.value) {
            var t = 'https://img.youtube.com/vi/' + ytMatch[1] + '/hqdefault.jpg';
            thumbInput.value = t;
            thumbImg.src = t;
            thumbPreview.classList.remove('hidden');
        }
    } else if (vimeoMatch) {
        iframe.src = 'https://player.vimeo.com/video/' + vimeoMatch[1];
        preview.classList.remove('hidden');
    } else {
        preview.classList.add('hidden');
        iframe.src = '';
    }
}

document.getElementById('admin-thumb-input').addEventListener('input', function() {
    if (this.value) {
        document.getElementById('admin-thumb-img').src = this.value;
        document.getElementById('admin-thumb-preview').classList.remove('hidden');
    } else {
        document.getElementById('admin-thumb-preview').classList.add('hidden');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    var u = document.getElementById('admin-video-url').value;
    if (u) onAdminVideoUrl(u);
});
</script>
@endpush
