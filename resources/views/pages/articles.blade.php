@extends('layouts.app')

@section('title', 'Artikel & Berita')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900">Artikel & Berita Terbaru</h1>
        <p class="text-sm text-gray-600 mt-1">Informasi seputar teknologi audio dan perkembangan produk speaker BlackSpider.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($articles as $article)
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm flex flex-col justify-between">
                <div>
                    <div class="h-44 bg-gray-50 flex items-center justify-center p-2 border-b">
                        <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="max-h-full max-w-full object-contain">
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between text-[11px] text-gray-500 mb-2">
                            <span class="bg-red-50 text-red-600 px-2 py-0.5 rounded font-medium">{{ $article->category }}</span>
                            <span>{{ \Carbon\Carbon::parse($article->published_at)->format('d M Y') }}</span>
                        </div>
                        <h2 class="font-bold text-base text-gray-900">{{ $article->title }}</h2>
                        <p class="text-xs text-gray-600 mt-2 line-clamp-3">{{ $article->content }}</p>
                    </div>
                </div>
                <div class="p-4 pt-0">
                    <a href="{{ route('articles.show', $article->id) }}" class="block text-center bg-slate-800 hover:bg-slate-700 text-white text-xs py-2 rounded">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white p-8 text-center rounded-lg border border-gray-200 text-sm text-gray-500">
                Belum ada artikel yang dipublikasikan.
            </div>
        @endforelse
    </div>
</div>
@endsection