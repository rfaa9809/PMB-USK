<div>
     <!-- Hasil Test -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Hasil Test</h1>
            <p class="text-gray-600">Berikut adalah hasil test Anda</p>
        </div>

        @if($hasil)
            <!-- Status Card -->
            <div class="p-8 mb-6 text-center bg-white rounded-lg shadow">
                @if($hasil['status'] === 'lulus')
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-green-100 rounded-full">
                        <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="mb-2 text-3xl font-bold text-green-600">SELAMAT!</h2>
                    <p class="text-lg text-gray-700">Anda Dinyatakan <span class="font-semibold text-green-600">LULUS</span></p>
                @else
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-red-100 rounded-full">
                        <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <h2 class="mb-2 text-3xl font-bold text-red-600">MOHON MAAF </h2>
                    <p class="text-lg text-gray-700">Anda Belum Berhasil Kali Ini</p>
                @endif
            </div>

            <!-- Skor Detail -->
            {{-- <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-4">
                <div class="p-6 text-center bg-white rounded-lg shadow">
                    <p class="mb-2 text-sm text-gray-600">Skor Anda</p>
                    <p class="text-4xl font-bold text-blue-600">{{ $hasil['skor'] }}</p>
                </div>

                <div class="p-6 text-center bg-white rounded-lg shadow">
                    <p class="mb-2 text-sm text-gray-600">Jawaban Benar</p>
                    <p class="text-4xl font-bold text-green-600">{{ $hasil['benar'] }}</p>
                </div>

                <div class="p-6 text-center bg-white rounded-lg shadow">
                    <p class="mb-2 text-sm text-gray-600">Jawaban Salah</p>
                    <p class="text-4xl font-bold text-red-600">{{ $hasil['salah'] }}</p>
                </div>

                <div class="p-6 text-center bg-white rounded-lg shadow">
                    <p class="mb-2 text-sm text-gray-600">Total Soal</p>
                    <p class="text-4xl font-bold text-gray-700">{{ $hasil['total'] }}</p>
                </div>
            </div> --}}

            <!-- Informasi Lanjutan -->
            <div class="p-6 bg-white rounded-lg shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-900">Informasi</h3>
                
                @if($hasil['status'] === 'lulus')
                    <div class="p-4 mb-4 rounded-lg bg-green-50">
                        <p class="text-sm text-green-800">
                            <span class="font-semibold">Selamat!</span> Anda telah lulus test seleksi. 
                            Silakan lakukan daftar ulang untuk melanjutkan proses pendaftaran.
                        </p>
                    </div>
                    <a href="{{ route('user.daftar-ulang') }}" class="inline-block px-6 py-3 text-white bg-green-600 rounded-lg hover:bg-green-700">
                        Lanjut Daftar Ulang →
                    </a>
                @else
                    <div class="p-4 rounded-lg bg-red-50">
                        <p class="text-sm text-red-800">
                            Mohon maaf, Anda belum mencapai nilai minimum 
                            Terima kasih telah mengikuti test seleksi PMB USK.
                        </p>
                    </div>
                @endif
            </div>
        @else
            <div class="p-8 mb-6 text-center bg-white rounded-lg shadow">
                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-red-100 rounded-full">
                        <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <h2 class="mb-2 text-3xl font-bold text-red-600">MOHON MAAF </h2>
                    <p class="text-lg text-gray-700">ikuti test terlebih dahulu, Pergi ke <a href="{{ route('user.test') }}" class="text-blue-600 hover:underline">halaman test</a></p>
            </div>
        @endif
</div>
