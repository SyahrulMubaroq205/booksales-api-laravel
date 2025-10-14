<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arul Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Lucide Icon --}}
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-100 text-gray-800 flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow-lg flex flex-col min-h-screen">
        <div class="p-5 border-b border-gray-100">
            <h1 class="text-lg font-bold text-blue-600">Arul Store</h1>
            <p class="text-sm text-gray-500">Panel Admin</p>
        </div>

        <nav class="flex-1 px-4 py-5 space-y-2">
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="flex items-center space-x-3 px-3 py-2 rounded-lg font-medium hover:bg-blue-50 hover:text-blue-600
               {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>

            {{-- Master Data --}}
            <p class="mt-5 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wide">Master Data</p>

            <a href="{{ route('books.index') }}"
                class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-blue-50 hover:text-blue-600
               {{ request()->routeIs('books.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                <i data-lucide="book" class="w-5 h-5"></i>
                <span>Books</span>
            </a>

            <a href="{{ route('genres.index') }}"
                class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-blue-50 hover:text-blue-600
               {{ request()->routeIs('genres.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                <i data-lucide="tag" class="w-5 h-5"></i>
                <span>Genre</span>
            </a>

            <a href="{{ route('authors.index') }}"
                class="flex items-center space-x-3 px-3 py-2 rounded-lg hover:bg-blue-50 hover:text-blue-600
               {{ request()->routeIs('authors.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Authors</span>
            </a>
        </nav>

        <div class="p-4 text-xs text-gray-400 border-t border-gray-100">
            © {{ date('Y') }} Arul Store
        </div>
    </aside>

    {{-- Main area --}}
    <div class="flex-1 flex flex-col min-h-screen">
        <nav class="bg-white shadow-sm px-6 py-3 flex justify-between items-center border-b border-gray-200">
            {{-- Logo + Judul --}}
            <div class="flex items-center space-x-3">
                <div class="h-8 w-8 rounded-full overflow-hidden">
                    <img src="{{ asset('images/gojo.png') }}" alt="Logo"
                        class="object-cover w-full h-full scale-200">
                </div>
                <span class="font-bold text-xl text-gray-800">Arul Store</span>
            </div>

            {{-- Info kanan --}}
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">Versi Beta</span>
                <div
                    class="bg-blue-100 text-blue-600 font-semibold rounded-full h-8 w-8 flex items-center justify-center">
                    A
                </div>
            </div>
        </nav>

        {{-- Konten utama --}}
        <main class="flex-1 p-8 overflow-y-auto bg-gray-50">
            @yield('content')
        </main>
    </div>


    {{-- Inisialisasi icon --}}
    <script>
        lucide.createIcons();
    </script>
</body>

</html>
