<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Garuda Hustler</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-orange-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-white text-2xl font-bold">🏀 Garuda Hustler</h1>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-white hover:text-orange-100 font-medium">Home</a>
                    <a href="{{ route('members.index') }}" class="text-white hover:text-orange-100 font-medium">Pemain</a>
                    <a href="{{ route('matches.index') }}" class="text-white hover:text-orange-100 font-medium">Pertandingan</a>
                    <a href="{{ route('gallery.index') }}" class="text-white hover:text-orange-100 font-medium">Galeri</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <p class="mb-2">&copy; 2025 Garuda Hustler - SMK NEGERI 1 GARUT</p>
                <p class="text-gray-400 text-sm">Unit Keahlian Teknologi Informasi</p>
            </div>
        </div>
    </footer>
</body>
</html>
