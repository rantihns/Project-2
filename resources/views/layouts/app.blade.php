<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - PT Maja Agung Elektrindo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <nav class="bg-slate-800 text-white shadow">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="font-bold text-lg hover:text-red-400">
                    PT Maja Agung Elektrindo
                    <span class="text-xs block text-gray-400 font-normal">Speaker BlackSpider</span>
                </a>

                <div class="hidden md:flex items-center space-x-1 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('home') ? 'bg-slate-900 text-red-400 font-bold' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('about') }}"
                       class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('about') ? 'bg-slate-900 text-red-400 font-bold' : '' }}">
                        Tentang Kami
                    </a>
                    <a href="{{ route('speakers.index') }}"
                       class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('speakers.*') ? 'bg-slate-900 text-red-400 font-bold' : '' }}">
                        Produk Speaker
                    </a>
                    <a href="{{ route('articles.public') }}"
                       class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('articles.*') ? 'bg-slate-900 text-red-400 font-bold' : '' }}">
                        Artikel
                    </a>
                    <a href="{{ route('galleries.public') }}"
                       class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('galleries.*') ? 'bg-slate-900 text-red-400 font-bold' : '' }}">
                        Galeri
                    </a>
                    <a href="{{ route('contact') }}"
                       class="px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('contact') ? 'bg-slate-900 text-red-400 font-bold' : '' }}">
                        Kontak
                    </a>

                    @if(session('admin_logged_in'))
                        <a href="{{ route('admin.dashboard') }}" class="ml-2 bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded text-xs font-semibold">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="ml-2 bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded text-xs font-semibold">
                            Login Admin
                        </a>
                    @endif
                </div>

                <div class="md:hidden">
                    <button id="btn-toggle" class="p-2 rounded text-gray-300 hover:text-white hover:bg-slate-700">☰</button>
                </div>
            </div>

            <div id="nav-mobile" class="hidden md:hidden pb-3 pt-1 space-y-1 text-sm">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded hover:bg-slate-700">Beranda</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded hover:bg-slate-700">Tentang Kami</a>
                <a href="{{ route('speakers.index') }}" class="block px-3 py-2 rounded hover:bg-slate-700">Produk Speaker</a>
                <a href="{{ route('articles.public') }}" class="block px-3 py-2 rounded hover:bg-slate-700">Artikel</a>
                <a href="{{ route('galleries.public') }}" class="block px-3 py-2 rounded hover:bg-slate-700">Galeri</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded hover:bg-slate-700">Kontak</a>
                <a href="{{ session('admin_logged_in') ? route('admin.dashboard') : route('login') }}" class="block px-3 py-2 rounded bg-red-600 text-white font-semibold">
                    {{ session('admin_logged_in') ? 'Dashboard Admin' : 'Login Admin' }}
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-6xl w-full mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-slate-800 text-gray-300 text-sm py-6 border-t border-slate-700 mt-10">
        <div class="max-w-6xl mx-auto px-4 text-center space-y-2">
            <p class="font-bold text-white">PT Maja Agung Elektrindo - Distributor Speaker BlackSpider</p>
            <p class="text-xs text-gray-400">Website Company Profile & Backend Management - Tugas Project Rekayasa Web</p>
            <p class="text-xs text-gray-500">&copy; {{ date('Y') }} Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('btn-toggle');
        const menu = document.getElementById('nav-mobile');
        if (btn && menu) {
            btn.addEventListener('click', () => menu.classList.toggle('hidden'));
        }
    </script>
</body>
</html>