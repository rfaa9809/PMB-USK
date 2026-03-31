<div class="py-4">
    <div class="px-4 mb-4">
        <h2 class="text-lg font-semibold text-gray-800">Portal Mahasiswa</h2>
        @if(Auth::user()->calonMahasiswa)
            <p class="text-sm text-gray-600">{{ Auth::user()->calonMahasiswa->nomor_test }}</p>
        @endif
    </div>

    <nav class="space-y-1">
        <a href="{{ route('user.dashboard') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('user.dashboard') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
        </a>

        <a href="{{ route('user.profil') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('user.profil') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Profil & Data Diri
        </a>

        <a href="{{ route('user.test') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('user.test') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Ikuti Test
        </a>

        <a href="{{ route('user.hasil') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('user.hasil') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            Hasil Test
        </a>

        <a href="{{ route('user.daftar-ulang') }}" 
           class="flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('user.daftar-ulang') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Daftar Ulang
        </a>
    </nav>
</div>