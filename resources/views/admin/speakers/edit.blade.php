@extends('layouts.admin')

@section('title', 'Edit Produk Speaker')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
    <div class="flex justify-between items-center border-b pb-3 mb-4">
        <h1 class="text-lg font-bold text-gray-900">Edit Produk Speaker</h1>
        <a href="{{ route('admin.speakers.index') }}" class="text-xs text-gray-600 hover:underline">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.speakers.update', $speaker->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Nama Produk Speaker</label>
            <input type="text" name="name" value="{{ old('name', $speaker->name) }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $speaker->category) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', (int)$speaker->price) }}" required min="0"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Daya (Power Rating)</label>
                <input type="text" name="power_rating" value="{{ old('power_rating', $speaker->power_rating) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Impedansi</label>
                <input type="text" name="impedance" value="{{ old('impedance', $speaker->impedance) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Respon Frekuensi</label>
                <input type="text" name="frequency_response" value="{{ old('frequency_response', $speaker->frequency_response) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Deskripsi Produk</label>
            <textarea name="description" rows="4" required
                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ old('description', $speaker->description) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Ganti Gambar Produk (Kosongkan jika tidak diubah)</label>
            <div class="mb-2">
                <img src="{{ asset($speaker->image) }}" alt="{{ $speaker->name }}" class="w-24 h-24 object-contain border rounded p-1 bg-gray-50">
            </div>
            <input type="file" name="image" accept="image/*"
                   class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50">
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.speakers.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded font-medium">Batal</a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium">Update Produk</button>
        </div>
    </form>
</div>
@endsection