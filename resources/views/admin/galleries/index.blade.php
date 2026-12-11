@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('content')
<div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm space-y-4">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-lg font-bold text-gray-900">Manajemen Galeri Perusahaan</h1>
            <p class="text-xs text-gray-500">Kelola foto dokumentasi produk, perakitan, dan quality control.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}"
           class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-2 rounded">
            + Tambah Foto Galeri
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($galleries as $gallery)
            <div class="border border-gray-200 rounded-lg overflow-hidden bg-gray-50 flex flex-col justify-between">
                <div>
                    <div class="h-44 bg-white flex items-center justify-center p-2 border-b">
                        <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}" class="max-h-full max-w-full object-contain">
                    </div>
                    <div class="p-3">
                        <span class="text-[11px] bg-slate-200 text-slate-700 px-2 py-0.5 rounded font-medium">{{ $gallery->category }}</span>
                        <h3 class="font-bold text-sm text-gray-900 mt-1.5">{{ $gallery->title }}</h3>
                        <p class="text-xs text-gray-600 mt-1">{{ $gallery->description }}</p>
                    </div>
                </div>
                <div class="p-3 bg-white border-t flex justify-end gap-2 text-xs">
                    <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                       class="bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1 rounded">
                        Edit
                    </a>
                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1 rounded">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-8 text-xs text-gray-500">
                Belum ada foto di galeri.
            </div>
        @endforelse
    </div>
</div>
@endsection