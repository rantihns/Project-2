@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Dashboard Administrator</h1>
            <p class="text-xs text-gray-500 mt-1">
                Selamat datang kembali, <strong>{{ session('admin_name') }}</strong>. Kelola seluruh konten Company Profile PT Maja Agung Elektrindo dari panel ini.
            </p>
        </div>
        <a href="{{ route('admin.speakers.pdf') }}" target="_blank"
           class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-medium px-4 py-2 rounded transition">
            Cetak Laporan PDF Produk
        </a>
    </div>

    {{-- Ringkasan Jumlah Data (4 Modul Wajib) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
            <span class="text-xs text-gray-500 font-medium">Total Produk Speaker</span>
            <p class="text-3xl font-bold text-red-600 mt-1">{{ $totalSpeakers }}</p>
            <a href="{{ route('admin.speakers.index') }}" class="text-xs text-slate-700 hover:underline mt-3 inline-block">
                Kelola Produk &rarr;
            </a>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
            <span class="text-xs text-gray-500 font-medium">Total Artikel / Berita</span>
            <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalArticles }}</p>
            <a href="{{ route('admin.articles.index') }}" class="text-xs text-slate-700 hover:underline mt-3 inline-block">
                Kelola Artikel &rarr;
            </a>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
            <span class="text-xs text-gray-500 font-medium">Total Foto Galeri</span>
            <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalGalleries }}</p>
            <a href="{{ route('admin.galleries.index') }}" class="text-xs text-slate-700 hover:underline mt-3 inline-block">
                Kelola Galeri &rarr;
            </a>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
            <span class="text-xs text-gray-500 font-medium">Data Profil Perusahaan</span>
            <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalProfiles }}</p>
            <a href="{{ route('admin.profiles.index') }}" class="text-xs text-slate-700 hover:underline mt-3 inline-block">
                Kelola Profil &rarr;
            </a>
        </div>
    </div>

    {{-- Tabel Ringkas Produk Terbaru --}}
    <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-bold text-gray-900">5 Produk Speaker Terbaru</h2>
            <a href="{{ route('admin.speakers.create') }}" class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-1.5 rounded">
                + Tambah Produk
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border border-gray-200">
                <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
                    <tr>
                        <th class="p-3">Gambar</th>
                        <th class="p-3">Nama Produk</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Daya</th>
                        <th class="p-3">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($latestSpeakers as $item)
                        <tr>
                            <td class="p-2.5">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="w-12 h-12 object-contain bg-gray-50 rounded border">
                            </td>
                            <td class="p-2.5 font-medium text-gray-900">{{ $item->name }}</td>
                            <td class="p-2.5">{{ $item->category }}</td>
                            <td class="p-2.5">{{ $item->power_rating }}</td>
                            <td class="p-2.5 font-semibold text-red-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection