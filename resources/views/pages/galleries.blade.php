@extends('layouts.app')

@section('title', 'Galeri Perusahaan')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900">Galeri Produk & Dokumentasi</h1>
        <p class="text-sm text-gray-600 mt-1">Dokumentasi perakitan, pengujian kualitas, dan lini produk speaker BlackSpider.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                <div class="h-52 bg-gray-50 flex items-center justify-center p-3 border-b">
                    <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}" class="max-h-full max-w-full object-contain">
                </div>
                <div class="p-4">
                    <span class="text-[11px] bg-gray-100 text-gray-700 px-2 py-0.5 rounded font-medium">{{ $gallery->category }}</span>
                    <h2 class="font-bold text-base text-gray-900 mt-2">{{ $gallery->title }}</h2>
                    @if($gallery->description)
                        <p class="text-xs text-gray-600 mt-1">{{ $gallery->description }}</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white p-8 text-center rounded-lg border border-gray-200 text-sm text-gray-500">
                Belum ada dokumentasi galeri.
            </div>
        @endforelse
    </div>
</div>
@endsection