@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg border border-gray-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Profil {{ $profile->company_name ?? 'PT Maja Agung Elektrindo' }}
        </h1>
        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
            {{ $profile->about_detail ?? 'PT Maja Agung Elektrindo adalah perusahaan yang bergerak di bidang perakitan dan distribusi peralatan audio serta sound system profesional di Indonesia.' }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold mb-3 text-red-600">Visi Kami</h2>
            <p class="text-sm text-gray-600 leading-relaxed">
                {{ $profile->vision ?? 'Menjadi penyedia solusi speaker dan sound system terpercaya di Indonesia.' }}
            </p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold mb-3 text-red-600">Misi Kami</h2>
            <ul class="text-sm text-gray-600 space-y-2 list-disc list-inside">
                @foreach(explode("\n", $profile->mission ?? "Menghadirkan produk speaker BlackSpider yang awet dan tahan lama.") as $misi)
                    @if(trim($misi) !== '')
                        <li>{{ trim($misi) }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection