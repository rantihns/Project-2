@extends('layouts.admin')

@section('title', 'Edit Profil Perusahaan')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
    <div class="flex justify-between items-center border-b pb-3 mb-4">
        <h1 class="text-lg font-bold text-gray-900">Edit Profil Perusahaan</h1>
        <a href="{{ route('admin.profiles.index') }}" class="text-xs text-gray-600 hover:underline">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.profiles.update', $profile->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Perusahaan</label>
                <input type="text" name="company_name" value="{{ old('company_name', $profile->company_name) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Brand Utama</label>
                <input type="text" name="brand_name" value="{{ old('brand_name', $profile->brand_name) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Deskripsi Singkat (Beranda)</label>
            <textarea name="about_short" rows="2" required
                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ old('about_short', $profile->about_short) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Profil Lengkap (Tentang Kami)</label>
            <textarea name="about_detail" rows="4" required
                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ old('about_detail', $profile->about_detail) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Visi Perusahaan</label>
                <textarea name="vision" rows="3" required
                          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ old('vision', $profile->vision) }}</textarea>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Misi Perusahaan (Pisahkan per baris)</label>
                <textarea name="mission" rows="3" required
                          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ old('mission', $profile->mission) }}</textarea>
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Alamat Kantor / Pabrik</label>
            <textarea name="address" rows="2" required
                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">{{ old('address', $profile->address) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Email Resmi</label>
                <input type="email" name="email" value="{{ old('email', $profile->email) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jam Operasional</label>
                <input type="text" name="operational_hours" value="{{ old('operational_hours', $profile->operational_hours) }}" required
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-red-500">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700 mb-1">Ganti Logo / Gambar Profil (Opsional)</label>
            @if($profile->logo)
                <div class="mb-2">
                    <img src="{{ asset($profile->logo) }}" alt="Logo" class="w-24 h-24 object-contain border rounded p-1 bg-gray-50">
                </div>
            @endif
            <input type="file" name="logo" accept="image/*"
                   class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50">
        </div>

        <div class="pt-2 flex justify-end gap-2">
            <a href="{{ route('admin.profiles.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded font-medium">Batal</a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-medium">Update Profil</button>
        </div>
    </form>
</div>
@endsection