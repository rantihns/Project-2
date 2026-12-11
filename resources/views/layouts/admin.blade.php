<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - PT Maja Agung Elektrindo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 flex flex-col min-h-screen">

    {{-- Top Navbar Admin --}}
    <nav class="bg-slate-900 text-white shadow border-b border-slate-700">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-6">
                    <a href="{{ route('admin.dashboard') }}" class="font-bold text-base text-white flex items-center gap-2">
                        <span class="bg-red-600 text-white text-xs px-2 py-0.5 rounded">ADMIN</span>
                        <span>BlackSpider Panel</span>
                    </a>

                    <div class="hidden md:flex space-x-1 text-xs font-medium">
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white font-bold' : 'text-gray-300' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.speakers.index') }}"
                           class="px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.speakers.*') ? 'bg-red-600 text-white font-bold' : 'text-gray-300' }}">
                            Produk Speaker
                        </a>
                        <a href="{{ route('admin.articles.index') }}"
                           class="px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.articles.*') ? 'bg-red-600 text-white font-bold' : 'text-gray-300' }}">
                            Artikel/Berita
                        </a>
                        <a href="{{ route('admin.galleries.index') }}"
                           class="px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.galleries.*') ? 'bg-red-600 text-white font-bold' : 'text-gray-300' }}">
                            Galeri
                        </a>
                        <a href="{{ route('admin.profiles.index') }}"
                           class="px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.profiles.*') ? 'bg-red-600 text-white font-bold' : 'text-gray-300' }}">
                            Profil Perusahaan
                        </a>
                    </div>
                </div>

                <div class="flex items-center space-x-3 text-xs">
                    <a href="{{ route('home') }}" target="_blank" class="text-gray-300 hover:text-white underline">
                        Lihat Website &nearr;
                    </a>
                    <span class="text-gray-500">|</span>
                    <span class="text-gray-300 hidden sm:inline">{{ session('admin_name', 'Admin') }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium px-3 py-1.5 rounded transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 py-6">
        @if(session('success'))
            <div class="bg-green-50 border border-green-300 text-green-800 text-xs font-medium rounded p-3 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-800 text-xs rounded p-3 mb-4">
                <p class="font-bold mb-1">Terjadi kesalahan input:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 text-xs text-gray-500 py-4 text-center mt-8">
        Backend Company Profile - PT Maja Agung Elektrindo (Speaker BlackSpider)
    </footer>
</body>
</html>