<x-guest-layout>
    <div class="flex items-center justify-center min-h-screen px-4 py-12 bg-gray-100">
        <div class="w-full max-w-md">
            <!-- Success Card -->
            <div class="overflow-hidden bg-white rounded-lg shadow-xl">
                <!-- Header -->
                <div class="px-6 py-8 text-center bg-gradient-to-r from-green-500 to-green-600">
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-white rounded-full">
                        <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-white">Pendaftaran Berhasil!</h1>
                    <p class="mt-2 text-green-100">Selamat datang di PMB USK</p>
                </div>

                <!-- Content -->
                <div class="px-6 py-8">
                    <div class="mb-6 text-center">
                        <p class="mb-2 text-sm text-gray-600">Nomor Test Anda:</p>
                        <div class="p-4 border-2 border-blue-200 rounded-lg bg-blue-50">
                            <p class="font-mono text-3xl font-bold tracking-wider text-blue-600">
                                {{ session('nomer_test') }}
                            </p>
                        </div>
                    </div>

                    <div class="p-4 mb-6 border-l-4 border-yellow-400 rounded bg-yellow-50">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Penting!</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p><strong>Simpan nomor test Anda dengan baik!</strong></p>
                                    <p class="mt-1">Gunakan nomor test ini untuk login ke sistem.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3 text-sm text-gray-600">
                        <h3 class="font-semibold text-gray-800">Langkah Selanjutnya:</h3>
                        <ol class="space-y-2 list-decimal list-inside">
                            <li>Login menggunakan <strong>Nomor Test</strong> Anda</li>
                            <li>Lengkapi data profil dan informasi pribadi</li>
                            <li>Ikuti test seleksi online</li>
                            <li>Tunggu pengumuman kelulusan</li>
                            <li>Lakukan daftar ulang jika dinyatakan lulus</li>
                        </ol>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('login') }}" class="block w-full px-4 py-3 text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Login Sekarang
                        </a>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="/" class="text-sm text-gray-600 hover:text-gray-800">
                            ← Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="p-4 mt-6 text-center bg-white rounded-lg shadow">
                <p class="text-sm text-gray-600">
                    Butuh bantuan? Hubungi kami di 
                    <a href="mailto:pmb@usk.ac.id" class="font-semibold text-blue-600 hover:text-blue-700">pmb@usk.ac.id</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>