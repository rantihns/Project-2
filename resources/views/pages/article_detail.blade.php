@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('articles.public') }}" class="text-sm text-red-600 hover:underline font-medium">&larr; Kembali ke Daftar Artikel</a>
    </div>

    <article class="bg-white rounded-lg border border-gray-200 p-6 sm:p-8 shadow-sm space-y-4">
        <div class="flex items-center gap-3 text-xs text-gray-500">
            <span class="bg-red-100 text-red-700 font-semibold px-2.5 py-0.5 rounded">{{ $article->category }}</span>
            <span>Oleh: <strong>{{ $article->author }}</strong></span>
            <span>&bull; {{ \Carbon\Carbon::parse($article->published_at)->format('d F Y') }}</span>
        </div>

        <h1 class="text-2xl font-bold text-gray-900">{{ $article->title }}</h1>

        <div class="bg-gray-50 border rounded-lg p-4 flex justify-center h-72">
            <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="max-h-full max-w-full object-contain">
        </div>

        <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-line pt-2">
            {{ $article->content }}
        </div>
    </article>
</div>
@endsection