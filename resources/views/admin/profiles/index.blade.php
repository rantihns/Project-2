@extends('layouts.admin')

@section('title', 'Kelola Profil Perusahaan')

@section('content')
<div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm space-y-4">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-lg font-bold text-gray-900">Manajemen Profil Perusahaan</h1>
            <p class="text-xs text-gray-500">Kelola identitas PT Maja Agung Elektrindo, Visi & Misi, serta informasi kontak.</p>
        </div>
        <a href="{{ route('admin.profiles.create') }}"
           class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-2 rounded">
            + Tambah Data Profil
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left border border-gray-200">
            <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
                <tr>
                    <th class="p-3">Nama Perusahaan</th>
                    <th class="p-3">Brand</th>
                    <th class="p-3">Telepon & Email</th>
                    <th class="p-3">Alamat Kantor</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($profiles as $profile)
                    <tr>
                        <td class="p-3 font-bold text-gray-900">{{ $profile->company_name }}</td>
                        <td class="p-3">{{ $profile->brand_name }}</td>
                        <td class="p-3">
                            <div>{{ $profile->phone }}</div>
                            <div class="text-gray-500">{{ $profile->email }}</div>
                        </td>
                        <td class="p-3 max-w-xs">{{ $profile->address }}</td>
                        <td class="p-3 text-center space-x-1 whitespace-nowrap">
                            <a href="{{ route('admin.profiles.edit', $profile->id) }}"
                               class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1 rounded">
                                Edit
                            </a>
                            <form action="{{ route('admin.profiles.destroy', $profile->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data profil ini?')">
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
                        <td colspan="5" class="p-6 text-center text-gray-500">Belum ada data profil perusahaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection