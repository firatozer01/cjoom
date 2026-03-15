@extends('layouts.admin')

@section('title', 'Yeni Şirket')

@section('admin-content')
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('admin.companies.index') }}" class="text-gray-400 hover:text-gray-600">&larr;</a>
    <h1 class="text-2xl font-extrabold text-gray-900">Yeni Şirket Ekle</h1>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 max-w-2xl">
    @if($errors->any())
    <div class="mb-4 p-3 bg-red-50 border border-red-100 rounded-xl text-sm text-red-600">
        <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('admin.companies.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @include('admin.companies._form')
        <div class="pt-2">
            <button type="submit" class="bg-brand hover:bg-brand-hover text-white font-semibold px-8 py-3 rounded-xl transition-colors shadow-sm">Kaydet</button>
        </div>
    </form>
</div>
@endsection
