<x-admin-layout>
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-6 mb-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Calon Maba -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 p-3 bg-blue-500 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1 ml-5">
                        <p class="text-sm font-medium text-gray-500">Total Pendaftar</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-gray-50">
                <a href="{{ route('admin.calon-mahasiswa.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    Lihat semua →
                </a>
            </div>
        </div>

        <!-- Lulus -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 p-3 bg-green-500 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1 ml-5">
                        <p class="text-sm font-medium text-gray-500">Lulus Test</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['lulus'] }}</p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-gray-50">
                <p class="text-sm text-gray-600">
                    {{ $stats['total'] > 0 ? round(($stats['lulus'] / $stats['total']) * 100, 1) : 0 }}% dari total
                </p>
            </div>
        </div>

        <!-- Belum Test -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 p-3 bg-yellow-500 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1 ml-5">
                        <p class="text-sm font-medium text-gray-500">Belum Test</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['belum_test'] }}</p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-gray-50">
                <p class="text-sm text-gray-600">Perlu melakukan test</p>
            </div>
        </div>

        <!-- Daftar Ulang -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 p-3 bg-purple-500 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1 ml-5">
                        <p class="text-sm font-medium text-gray-500">Sudah Daftar Ulang</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['daftar_ulang'] }}</p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-3 bg-gray-50">
                <a href="{{ route('admin.daftar-ulang.index') }}" class="text-sm font-medium text-purple-600 hover:text-purple-800">
                    Verifikasi →
                </a>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Quick Actions -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-900">Quick Actions</h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('admin.calon-mahasiswa.create') }}" 
                       class="flex items-center justify-center px-4 py-3 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Pendaftar
                    </a>
                    <a href="{{ route('admin.soal-test.index') }}" 
                       class="flex items-center justify-center px-4 py-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Kelola Soal
                    </a>
                    <a href="{{ route('admin.hasil-test.index') }}" 
                       class="flex items-center justify-center px-4 py-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Hasil Test
                    </a>
                    <a href="{{ route('admin.daftar-ulang.index') }}" 
                       class="flex items-center justify-center px-4 py-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Verifikasi
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Pendaftar -->
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Pendaftar Terbaru</h3>
                    <a href="{{ route('admin.calon-mahasiswa.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                        Lihat semua
                    </a>
                </div>
                <div class="space-y-4">
                    @forelse($recentCalonMahasiswa as $calon)
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-full">
                                <span class="text-sm font-medium text-blue-800">
                                    {{ substr($calon->nama_lengkap ?? 'N', 0, 1) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0 ml-4">
                            <p class="text-sm font-medium text-gray-900 truncate">
                                {{ $calon->nama_lengkap ?? 'Belum lengkap' }}
                            </p>
                            <p class="text-xs text-gray-500 truncate">
                                {{ $calon->nomor_test }} • {{ $calon->jurusan_pilihan ?? 'Belum memilih' }}
                            </p>
                        </div>
                        <div>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $calon->status_test == 'sudah' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $calon->status_test == 'sudah' ? 'Sudah Test' : 'Belum Test' }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <p class="py-4 text-center text-gray-500">Belum ada pendaftar</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="mt-6 overflow-hidden bg-white rounded-lg shadow">
        <div class="p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-900">Statistik Pendaftaran</h3>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <!-- By Jurusan -->
                <div>
                    <h4 class="mb-3 text-sm font-medium text-gray-700">Berdasarkan Jurusan</h4>
                    <div class="space-y-2">
                        @forelse($jurusanStats as $jurusan => $count)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">{{ $jurusan }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ $count }}</span>
                        </div>
                        @empty
                        <p class="text-sm text-gray-500">Belum ada data</p>
                        @endforelse
                    </div>
                </div>
                
                <!-- By Status Test -->
                <div>
                    <h4 class="mb-3 text-sm font-medium text-gray-700">Berdasarkan Status Test</h4>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Sudah Test</span>
                            <span class="text-sm font-medium text-green-600">{{ $stats['sudah_test'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Belum Test</span>
                            <span class="text-sm font-medium text-yellow-600">{{ $stats['belum_test'] }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- By Kelulusan -->
                <div>
                    <h4 class="mb-3 text-sm font-medium text-gray-700">Berdasarkan Kelulusan</h4>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Lulus</span>
                            <span class="text-sm font-medium text-green-600">{{ $stats['lulus'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Tidak Lulus</span>
                            <span class="text-sm font-medium text-red-600">{{ $stats['tidak_lulus'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Belum Diumumkan</span>
                            <span class="text-sm font-medium text-gray-600">{{ $stats['total'] - $stats['lulus'] - $stats['tidak_lulus'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>