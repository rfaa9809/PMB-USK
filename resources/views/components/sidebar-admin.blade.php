<div class="py-4">
    <div class="px-4 mb-4">
        <h2 class="text-lg font-semibold text-white">Admin Panel</h2>
        <p class="text-sm text-gray-400">USK PMB System</p>
    </div>

    <nav class="space-y-1">
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-300 transition hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-gray-900 text-white' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
        </a>

        <a href="{{ route('admin.calon-mahasiswa.index') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-300 transition hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.calon-mahasiswa.*') ? 'bg-gray-900 text-white' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            Calon Mahasiswa
        </a>

        <a href="{{ route('admin.soal-test.index') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-300 transition hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.soal-test.*') ? 'bg-gray-900 text-white' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Soal Test
        </a>

        <a href="{{ route('admin.hasil-test.index') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-300 transition hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.hasil-test.*') ? 'bg-gray-900 text-white' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            Hasil Test & Kelulusan
        </a>

        <a href="{{ route('admin.daftar-ulang.index') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-300 transition hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.daftar-ulang.*') ? 'bg-gray-900 text-white' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Verifikasi Daftar Ulang
        </a>
    </nav>
</div>