@extends('layouts.app')

@section('title', 'Login Administrator')

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 sm:p-8">
        <div class="text-center mb-6">
            <span class="inline-block bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded mb-2">
                Backend Administrator
            </span>
            <h1 class="text-2xl font-bold text-gray-900">Login Admin</h1>
            <p class="text-xs text-gray-500 mt-1">PT Maja Agung Elektrindo - Speaker BlackSpider</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded p-3 mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded p-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-sm">
            @csrf
            <div>
                <label for="email" class="block font-medium text-gray-700 mb-1">Email Administrator</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@majaagung.co.id"
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-red-500">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                       placeholder="Masukkan password"
                       class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-red-500">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded text-sm transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
            Akun Default: <strong>admin@majaagung.co.id</strong> / <strong>admin123</strong>
        </div>
    </div>
</div>
@endsection