<x-guest-layout>


    <x-slot name="title">Selamat Datang - PMB USK  </x-slot>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-[#1F2838] to-[#273C5B] text-white">
        <div class="px-4 py-20 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="relative max-w-3xl text-left justify-left">
                <h1 class="mb-4 text-4xl font-extrabold tracking-tight sm:text-5xl md:text-6xl">
                    Pendaftaran Mahasiswa Baru
                </h1>
                <p class="mb-8 text-xl text-blue-100 sm:text-2xl">
                    Universitas Sinergi Kompetensi - USK
                </p>
                <p class="mx-auto mb-10 text-lg text-blue-100 max-w-1xl">
                    Bergabunglah dengan ribuan mahasiswa yang telah meraih impian mereka. 
                    Daftar sekarang dan mulai perjalanan akademik Anda!
                </p>
                <div class="flex gap-4 justify-left">
                    <a href="{{ route('register') }}" class="px-8 py-3 text-lg font-semibold text-blue-600 bg-white rounded-lg shadow-lg hover:bg-gray-100">
                        Daftar Sekarang
                    </a>
                    <a href="#tentang" class="px-8 py-3 text-lg font-semibold text-white border-2 border-white rounded-lg hover:bg-white hover:text-blue-600">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
             
                <img src="{{ asset('img/college.svg') }}" alt="Hero Image" class="absolute hidden object-contain start-full -top-10 w-96 rounded-2xl md:block">
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="text-center">
                    <div class="mb-2 text-4xl font-bold text-blue-600">50+</div>
                    <div class="text-gray-600">Program Studi</div>
                </div>
                <div class="text-center">
                    <div class="mb-2 text-4xl font-bold text-blue-600">10K+</div>
                    <div class="text-gray-600">Mahasiswa Aktif</div>
                </div>
                <div class="text-center">
                    <div class="mb-2 text-4xl font-bold text-blue-600">95%</div>
                    <div class="text-gray-600">Tingkat Kelulusan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Section -->
    <section id="alur" class="py-16">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Alur PMB USK</h2>
                <p class="mt-4 text-lg text-gray-600">Proses pendaftaran yang mudah dan cepat</p>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-4">
                <!-- Step 1 -->
                <div class="p-6 text-center bg-white rounded-lg shadow">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 text-lg font-semibold text-gray-900">1. Registrasi</h3>
                    <p class="text-gray-600">Buat akun dan dapatkan nomor test</p>
                </div>

                <!-- Step 2 -->
                <div class="p-6 text-center bg-white rounded-lg shadow">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 text-lg font-semibold text-gray-900">2. Ikuti Test</h3>
                    <p class="text-gray-600">Kerjakan soal test online</p>
                </div>

                <!-- Step 3 -->
                <div class="p-6 text-center bg-white rounded-lg shadow">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 text-lg font-semibold text-gray-900">3. Lihat Hasil</h3>
                    <p class="text-gray-600">Cek hasil test dan kelulusan</p>
                </div>

                <!-- Step 4 -->
                <div class="p-6 text-center bg-white rounded-lg shadow">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-blue-100 rounded-full">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="mb-2 text-lg font-semibold text-gray-900">4. Daftar Ulang</h3>
                    <p class="text-gray-600">Upload dokumen & dapatkan NIM</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Jurusan Section -->
    <section id="jurusan" class="py-16 bg-white">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Program Studi Populer</h2>
                <p class="mt-4 text-lg text-gray-600">Pilih jurusan yang sesuai dengan minat Anda</p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach(['Teknik Informatika', 'Teknik Elektro', 'Teknik Sipil', 'Kedokteran', 'Ekonomi', 'Hukum'] as $jurusan)
                    <div class="p-6 transition border border-gray-200 rounded-lg hover:shadow-lg">
                        <h3 class="mb-2 text-lg font-semibold text-gray-900">{{ $jurusan }}</h3>
                        <p class="mb-4 text-gray-600">Program studi berkualitas dengan akreditasi unggul</p>
                        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700">
                            Daftar Sekarang →
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-[#273C5B]">
        <div class="px-4 mx-auto text-center max-w-7xl sm:px-6 lg:px-8">
            <h2 class="mb-4 text-3xl font-bold text-white sm:text-4xl">
                Siap Memulai Perjalanan Akademik Anda?
            </h2>
            <p class="mb-8 text-xl text-blue-100">
                Daftar sekarang dan raih masa depan cerah bersama USK
            </p>
            <a href="{{ route('register') }}" class="inline-block px-8 py-3 text-lg font-semibold text-blue-600 bg-white rounded-lg shadow-lg hover:bg-gray-100">
                Daftar Sekarang
            </a>
        </div>
    </section>

    <!-- Kontak Section -->
    <section id="kontak" class="py-16 bg-gray-50">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Hubungi Kami</h2>
                <p class="mt-4 text-lg text-gray-600">Butuh bantuan? Kami siap membantu Anda</p>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-blue-100 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold text-gray-900">Telepon</h3>
                    <p class="text-gray-600">(0651) 12345678</p>
                </div>

                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-blue-100 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold text-gray-900">Email</h3>
                    <p class="text-gray-600">pmb@usk.ac.id</p>
                </div>

                <div class="text-center">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-blue-100 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 font-semibold text-gray-900">Alamat</h3>
                    <p class="text-gray-600">Jl. Teuku Nyak Arief, Banda Aceh</p>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>