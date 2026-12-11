@extends('layouts.admin')

@section('title', 'Kelola Artikel & Berita')

@section('content')
<div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm space-y-4">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-lg font-bold text-gray-900">Manajemen Artikel & Berita</h1>
            <p class="text-xs text-gray-500">Kelola publikasi berita dan edukasi audio perusahaan.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}"
           class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-2 rounded">
            + Tambah Artikel
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left border border-gray-200">
            <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Sampul</th>
                    <th class="p-3">Judul Artikel</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Penulis</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($articles as $index => $article)
                    <tr>
                        <td class="p-3">{{ $index + 1 }}</td>
                        <td class="p-2.5">
                            <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="w-16 h-12 object-cover border rounded">
                        </td>
                        <td class="p-3 font-bold text-gray-900">{{ $article->title }}</td>
                        <td class="p-3">{{ $article->category }}</td>
                        <td class="p-3">{{ $article->author }}</td>
                        <td class="p-3">{{ \Carbon\Carbon::parse($article->published_at)->format('d/m/Y') }}</td>
                        <td class="p-3 text-center space-x-1 whitespace-nowrap">
                            <a href="{{ route('admin.articles.edit', $article->id) }}"
                               class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1 rounded">
                                Edit
                            </a>
                            <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1 rounded">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">Belum ada artikel yang diterbitkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection