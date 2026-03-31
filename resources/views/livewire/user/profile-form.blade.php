<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Profil & Data Diri</h1>
        <p class="text-gray-600">Lengkapi data diri Anda untuk melanjutkan pendaftaran</p>
    </div>

    @if(session('success'))
        <div class="p-4 mb-6 text-green-800 bg-green-100 border border-green-200 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 mb-6 text-red-800 bg-red-100 border border-red-200 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="p-6 bg-white rounded-lg shadow">
        @if(Auth::user()->calonMahasiswa)
            <div class="mb-6">
                <div class="flex items-center justify-between p-4 rounded-lg bg-blue-50">
                    <div>
                        <p class="text-sm text-gray-600">Nomor Test Anda</p>
                        <p class="font-mono text-2xl font-bold text-blue-600">
                            {{ Auth::user()->calonMahasiswa->nomer_test }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="inline-flex px-3 py-1 text-xs font-semibold text-gray-800 bg-gray-200 rounded-full" {{ Auth::user()->calonMahasiswa->nama_lengkap && Auth::user()->calonMahasiswa->nik ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}>
                            {{ Auth::user()->calonMahasiswa->nama_lengkap && Auth::user()->calonMahasiswa->nik ? 'Lengkap' : 'Belum Lengkap' }}
                        </span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('user.profil.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Lengkap -->
                <div>
                    <label for="nama_lengkap" class="block mb-2 text-sm font-medium text-gray-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nama_lengkap" 
                        name="nama_lengkap" 
                        value="{{ old('nama_lengkap', Auth::user()->calonMahasiswa->nama_lengkap) }}"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required
                    >
                    @error('nama_lengkap')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NIK -->
                <div>
                    <label for="nik" class="block mb-2 text-sm font-medium text-gray-700">
                        NIK (Nomor Induk Kependudukan) <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nik" 
                        name="nik" 
                        value="{{ old('nik', Auth::user()->calonMahasiswa->nik) }}"
                        maxlength="16"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nik')
                            border-red-500) @enderror"
                        required
                    >
                    @error('nik')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">16 digit</p>
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Jenis Kelamin <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-4">
                        <label class="flex items-center">
                            <input 
                                type="radio" 
                                name="jenis_kelamin" 
                                value="L" 
                                {{ old('jenis_kelamin', Auth::user()->calonMahasiswa->jenis_kelamin) == 'L' ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                            >
                            <span class="ml-2 text-gray-700">Laki-laki</span>
                        </label>
                        <label class="flex items-center">
                            <input 
                                type="radio" 
                                name="jenis_kelamin" 
                                value="P"
                                {{ old('jenis_kelamin', Auth::user()->calonMahasiswa->jenis_kelamin) == 'P' ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                            >
                            <span class="ml-2 text-gray-700">Perempuan</span>
                        </label>
                    </div>
                    @error('jenis_kelamin')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tempat Lahir -->
                <div>
                    <label for="tempat_lahir" class="block mb-2 text-sm font-medium text-gray-700">
                        Tempat Lahir <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="tempat_lahir" 
                        name="tempat_lahir" 
                        value="{{ old('tempat_lahir', Auth::user()->calonMahasiswa->tempat_lahir) }}"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('tempat_lahir') border-red-500) @enderror"
                        required
                    >
                    @error('tempat_lahir')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label for="tanggal_lahir" class="block mb-2 text-sm font-medium text-gray-700">
                        Tanggal Lahir <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="tanggal_lahir" 
                        name="tanggal_lahir" 
                        value="{{ old('tanggal_lahir', Auth::user()->calonMahasiswa->tanggal_lahir ? Auth::user()->calonMahasiswa->tanggal_lahir->format('Y-m-d') : '') }}"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('tanggal_lahir') border-red-500) @enderror"
                        required
                    >
                    @error('tanggal_lahir')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block mb-2 text-sm font-medium text-gray-700">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="alamat" 
                        name="alamat" 
                        rows="3"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('alamat') border-red-500) @enderror"
                        required
                    >{{ old('alamat', Auth::user()->calonMahasiswa->alamat) }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No HP -->
                <div>
                    <label for="no_hp" class="block mb-2 text-sm font-medium text-gray-700">
                        No. HP/WhatsApp <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="tel" 
                        id="no_hp" 
                        name="no_hp" 
                        value="{{ old('no_hp', Auth::user()->calonMahasiswa->no_hp) }}"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('no_hp') border-red-500) @enderror"
                        required
                    >
                    @error('no_hp')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Contoh: 08123456789</p>
                </div>

                <!-- Asal Sekolah -->
                <div>
                    <label for="asal_sekolah" class="block mb-2 text-sm font-medium text-gray-700">
                        Asal Sekolah <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="asal_sekolah" 
                        name="asal_sekolah" 
                        value="{{ old('asal_sekolah', Auth::user()->calonMahasiswa->asal_sekolah) }}"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('asal_sekolah') border-red-500) @enderror"
                        required
                    >
                    @error('asal_sekolah')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jurusan Pilihan -->
                <div>
                    <label for="jurusan_pilihan" class="block mb-2 text-sm font-medium text-gray-700">
                        Jurusan Pilihan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="jurusan_pilihan" 
                        name="jurusan_pilihan"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jurusan_pilihan')
                            border-red-500)
                        @enderror"
                        required
                    >
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="Teknik Informatika" {{ old('jurusan_pilihan', Auth::user()->calonMahasiswa->jurusan_pilihan) == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                        <option value="Teknik Elektro" {{ old('jurusan_pilihan', Auth::user()->calonMahasiswa->jurusan_pilihan) == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
                        <option value="Teknik Sipil" {{ old('jurusan_pilihan', Auth::user()->calonMahasiswa->jurusan_pilihan) == 'Teknik Sipil' ? 'selected' : '' }}>Teknik Sipil</option>
                        <option value="Kedokteran" {{ old('jurusan_pilihan', Auth::user()->calonMahasiswa->jurusan_pilihan) == 'Kedokteran' ? 'selected' : '' }}>Kedokteran</option>
                        <option value="Ekonomi" {{ old('jurusan_pilihan', Auth::user()->calonMahasiswa->jurusan_pilihan) == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                        <option value="Hukum" {{ old('jurusan_pilihan', Auth::user()->calonMahasiswa->jurusan_pilihan) == 'Hukum' ? 'selected' : '' }}>Hukum</option>
                    </select>
                    @error('jurusan_pilihan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                  <!-- Submit Button -->
                <div class="flex justify-end gap-4">
                    <button 
                        type="submit"
                        class="px-6 py-3 text-white transition-colors duration-200 bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Simpan Data
                    </button>
                </div>
            </form>
        @else
            <div class="p-4 text-center text-gray-600">
                <p>Data calon mahasiswa tidak ditemukan.</p>
                <a href="{{ route('user.dashboard') }}" class="inline-block mt-2 text-blue-600 hover:underline">
                    Kembali ke Dashboard
                </a>
            </div>
        @endif

        
    </div>
</div>