@extends('layouts.admin')

@section('title', 'Tambah Produk Speaker')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
    <div class="flex justify-between items-center border-b pb-3 mb-4">
        <h1 class="text-lg font-bold text-gray-900">Tambah Produk Speaker Baru</h1>
        <a href="{{ route('admin.speakers.index') }}" class="text-xs text-gray-600 hover:underline">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.speakers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
        @csrf
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Nama Produk Speaker</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: BlackSpider Pro-18 Subwoofer"
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category') }}" required placeholder="Contoh: Box Speaker / Subwoofer Aktif"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" required min="0" placeholder="1500000"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Daya (Power Rating)</label>
                <input type="text" name="power_rating" value="{{ old('power_rating') }}" required placeholder="500 Watt RMS"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Impedansi</label>
                <input type="text" name="impedance" value="{{ old('impedance') }}" required placeholder="8 Ohm"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Respon Frekuensi</label>
                <input type="text" name="frequency_response" value="{{ old('frequency_response') }}" required placeholder="40 Hz - 18 kHz"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Deskripsi Produk</label>
            <textarea name="description" rows="4" required placeholder="Tuliskan spesifikasi dan keunggulan speaker..."
                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Upload Gambar Produk (JPG/PNG/WEBP, Maks 2MB)</label>
            <input type="file" name="image" accept="image/*" required
                   class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50">
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.speakers.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded font-medium">Batal</a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium">Simpan Produk</button>
        </div>
    </form>
</div>
@endsection