@extends('layouts.admin')

@section('title', 'Kelola Produk Speaker')

@section('content')
<div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm space-y-4">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h1 class="text-lg font-bold text-gray-900">Manajemen Produk Speaker BlackSpider</h1>
            <p class="text-xs text-gray-500">Tambah, ubah, hapus, dan cetak laporan PDF produk speaker.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.speakers.pdf') }}" target="_blank"
               class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-medium px-3 py-2 rounded">
                Export PDF
            </a>
            <a href="{{ route('admin.speakers.create') }}"
               class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-2 rounded">
                + Tambah Produk
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left border border-gray-200">
            <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
                <tr>
                    <th class="p-3">No</th>
                    <th class="p-3">Foto</th>
                    <th class="p-3">Nama Speaker</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Daya & Impedansi</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($speakers as $index => $speaker)
                    <tr>
                        <td class="p-3">{{ $index + 1 }}</td>
                        <td class="p-2.5">
                            <img src="{{ asset($speaker->image) }}" alt="{{ $speaker->name }}" class="w-14 h-14 object-contain bg-gray-50 border rounded">
                        </td>
                        <td class="p-3 font-bold text-gray-900">{{ $speaker->name }}</td>
                        <td class="p-3">{{ $speaker->category }}</td>
                        <td class="p-3">
                            <div>{{ $speaker->power_rating }}</div>
                            <div class="text-gray-500">{{ $speaker->impedance }} | {{ $speaker->frequency_response }}</div>
                        </td>
                        <td class="p-3 font-semibold text-red-600">Rp {{ number_format($speaker->price, 0, ',', '.') }}</td>
                        <td class="p-3 text-center space-x-1 whitespace-nowrap">
                            <a href="{{ route('admin.speakers.edit', $speaker->id) }}"
                               class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1 rounded">
                                Edit
                            </a>
                            <form action="{{ route('admin.speakers.destroy', $speaker->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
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
                        <td colspan="7" class="p-6 text-center text-gray-500">Belum ada data produk speaker.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection