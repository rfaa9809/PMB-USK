<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-[#F5F7FA]">
        <!-- Navbar untuk Guest -->
        <nav class="bg-[#1F2838] border-gray-200 shadow-sm">
            <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="flex items-center shrink-0">
                            <a href="/" class="flex items-center">
                                <img class="w-16 h-16 mr-2" src="{{ asset('img/universitas_sk.png') }}" alt="Logo PMB USK">
                                <span class="text-xl font-bold text-[#F9FAFB]">PMB USK</span>
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:ml-10 sm:flex">
                            <a href="/" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-[#F9FAFB] border-b-2 border-transparent hover:border-gray-300">
                                Beranda
                            </a>
                            <a href="#alur" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-[#F9FAFB] border-b-2 border-transparent hover:border-gray-300 hover:text-gray-350">
                                Alur Pendaftaran
                            </a>
                            <a href="#jurusan" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-[#F9FAFB] border-b-2 border-transparent hover:border-gray-300 hover:text-gray-350">
                                Jurusan
                            </a>
                            <a href="#kontak" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-[#F9FAFB] border-b-2 border-transparent hover:border-gray-300 hover:text-gray-350">
                                Kontak
                            </a>
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 mr-2 text-sm font-semibold text-[#F9FAFB] hover:text-gray-300">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                                Daftar Sekarang
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="py-8 mt-12 bg-gray-800">
            <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="text-center">
                    <p class="text-sm text-gray-400">
                        &copy; {{ date('Y') }} PMB USK. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>