{{-- resources/views/user/dashboard.blade.php --}}
<x-user-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Calon Mahasiswa</h1>
        <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}</p>
    </div>

    @if(session('success'))
        <div class="p-4 mb-4 text-green-700 bg-green-100 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="p-4 mb-4 text-red-700 bg-red-100 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    @if(Auth::user()->calonMahasiswa)
        <!-- Status Card -->
        <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-4">
            <!-- Nomor Test -->
            <div class="p-6 rounded-lg shadow bg-blue-50">
                <h3 class="mb-2 text-lg font-semibold text-gray-700">Nomor Test</h3>
                <p class="font-mono text-2xl font-bold text-blue-600">
                    {{ Auth::user()->calonMahasiswa->nomer_test }}
                </p>
            </div>

            <!-- Status Data -->
            <div class="p-6 bg-white border rounded-lg shadow">
                <h3 class="mb-2 text-lg font-semibold text-gray-700">Data Diri</h3>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Status:</span>
                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full 
                        {{ Auth::user()->calonMahasiswa->nama_lengkap && Auth::user()->calonMahasiswa->nik ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ Auth::user()->calonMahasiswa->nama_lengkap && Auth::user()->calonMahasiswa->nik ? 'Lengkap' : 'Belum Lengkap' }}
                    </span>
                </div>
            </div>

            <!-- Status Tes -->
            <div class="p-6 bg-white border rounded-lg shadow">
                <h3 class="mb-2 text-lg font-semibold text-gray-700">Tes Masuk</h3>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Status:</span>
                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full 
                        {{ Auth::user()->calonMahasiswa->status_test == 'sudah' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ Auth::user()->calonMahasiswa->status_test == 'sudah' ? 'Sudah' : 'Belum' }}
                    </span>
                </div>
            </div>

            <!-- Status Daftar Ulang -->
            <div class="p-6 bg-white border rounded-lg shadow">
                <h3 class="mb-2 text-lg font-semibold text-gray-700">Daftar Ulang</h3>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Status:</span>
                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full 
                        {{ Auth::user()->calonMahasiswa->daftar_ulang == 'sudah' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ Auth::user()->calonMahasiswa->daftar_ulang == 'sudah' ? 'Sudah' : 'Belum' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Lengkapi Data Diri -->
            <div class="p-6 bg-white border rounded-lg shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-700">Lengkapi Data Diri</h3>
                <p class="mb-4 text-gray-600">Lengkapi data diri Anda sebelum mengikuti tes masuk.</p>
                <a href="{{ route('user.profil') }}" 
                   class="inline-flex items-center px-4 py-2 text-white transition-colors duration-200 bg-blue-600 rounded-lg hover:bg-blue-700">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    Isi Data Diri
                </a>
            </div>

            <!-- Tes Masuk -->
            <div class="p-6 bg-white border rounded-lg shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-700">Tes Masuk</h3>
                <p class="mb-4 text-gray-600">Ikuti tes masuk setelah melengkapi data diri.</p>
                @if(Auth::user()->calonMahasiswa->nama_lengkap && Auth::user()->calonMahasiswa->nik)
                    <a href="{{ route('user.test') }}" 
                       class="inline-flex items-center px-4 py-2 text-white transition-colors duration-200 bg-green-600 rounded-lg hover:bg-green-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Mulai Tes
                    </a>
                @else
                    <button disabled
                       class="inline-flex items-center px-4 py-2 text-white bg-gray-400 rounded-lg cursor-not-allowed">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Lengkapi Data Terlebih dahulu
                    </button>
                @endif
            </div>
        </div>

        <!-- Info Data -->
        @if(Auth::user()->calonMahasiswa->nama_lengkap)
            <div class="p-6 mt-8 bg-white border rounded-lg shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-700">Data Diri Anda</h3>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <p class="text-sm text-gray-600">Nama Lengkap</p>
                        <p class="font-medium">{{ Auth::user()->calonMahasiswa->nama_lengkap }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jurusan Pilihan</p>
                        <p class="font-medium">{{ Auth::user()->calonMahasiswa->jurusan_pilihan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Asal Sekolah</p>
                        <p class="font-medium">{{ Auth::user()->calonMahasiswa->asal_sekolah }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status Kelulusan</p>
                        <p class="font-medium">
                            @if(Auth::user()->calonMahasiswa->status_kelulusan == 'lulus')
                                <span class="text-green-600">Lulus</span>
                            @elseif(Auth::user()->calonMahasiswa->status_kelulusan == 'tidak_lulus')
                                <span class="text-red-600">Tidak Lulus</span>
                            @else
                                <span class="text-gray-600">Belum Ditetapkan</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endif

    @else
        <div class="p-8 text-center bg-white border rounded-lg shadow">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="mb-2 text-xl font-semibold text-gray-700">Data Tidak Ditemukan</h3>
            <p class="mb-4 text-gray-600">Data calon mahasiswa tidak ditemukan untuk akun Anda.</p>
            <p class="text-sm text-gray-500">Silakan hubungi administrasi untuk bantuan.</p>
        </div>
    @endif
</x-user-layout>