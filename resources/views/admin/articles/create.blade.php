@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
    <div class="flex justify-between items-center border-b pb-3 mb-4">
        <h1 class="text-lg font-bold text-gray-900">Tulis Artikel / Berita Baru</h1>
        <a href="{{ route('admin.articles.index') }}" class="text-xs text-gray-600 hover:underline">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
        @csrf
        <div>
            <label class="block font-semibold text-gray-700 mb-1">Judul Artikel</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category') }}" required placeholder="Berita Produk / Tips"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Penulis</label>
                <input type="text" name="author" value="{{ old('author', session('admin_name')) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tanggal Publikasi</label>
                <input type="date" name="published_at" value="{{ old('published_at', date('Y-m-d')) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Isi Artikel</label>
            <textarea name="content" rows="6" required
                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ old('content') }}</textarea>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Upload Gambar Sampul</label>
            <input type="file" name="image" accept="image/*" required
                   class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50">
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.articles.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded font-medium">Batal</a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium">Terbitkan Artikel</button>
        </div>
    </form>
</div>
@endsection