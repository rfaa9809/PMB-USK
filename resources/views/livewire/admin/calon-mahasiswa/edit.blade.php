<div>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Data Calon Mahasiswa</h1>
                <p class="text-gray-600">Update informasi pendaftar</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Nomor Test</p>
                <p class="text-lg font-mono font-bold text-blue-600">{{ $calonMahasiswa->nomer_test }}</p>
            </div>
        </div>
    </div>

    <div class="p-6 bg-white rounded-lg shadow">
        <form wire:submit.prevent="update">
            <!-- Informasi Akun -->
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-800">Informasi Akun</h2>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-700">
                            Nama User <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            wire:model="name"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-700">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            wire:model="email"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('email') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <hr class="my-6">

            <!-- Data Pribadi -->
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-800">Data Pribadi</h2>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="nama_lengkap" class="block mb-2 text-sm font-medium text-gray-700">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="nama_lengkap" 
                            wire:model="nama_lengkap"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('nama_lengkap') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="nik" class="block mb-2 text-sm font-medium text-gray-700">
                            NIK <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="nik" 
                            wire:model="nik"
                            maxlength="16"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('nik') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-4">
                            <label class="flex items-center">
                                <input 
                                    type="radio" 
                                    wire:model="jenis_kelamin" 
                                    value="L"
                                    class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                                >
                                <span class="ml-2 text-gray-700">Laki-laki</span>
                            </label>
                            <label class="flex items-center">
                                <input 
                                    type="radio" 
                                    wire:model="jenis_kelamin" 
                                    value="P"
                                    class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                                >
                                <span class="ml-2 text-gray-700">Perempuan</span>
                            </label>
                        </div>
                        @error('jenis_kelamin') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="tempat_lahir" class="block mb-2 text-sm font-medium text-gray-700">
                            Tempat Lahir <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="tempat_lahir" 
                            wire:model="tempat_lahir"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('tempat_lahir') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block mb-2 text-sm font-medium text-gray-700">
                            Tanggal Lahir <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tanggal_lahir" 
                            wire:model="tanggal_lahir"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('tanggal_lahir') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="no_hp" class="block mb-2 text-sm font-medium text-gray-700">
                            No. HP <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="tel" 
                            id="no_hp" 
                            wire:model="no_hp"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('no_hp') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="alamat" class="block mb-2 text-sm font-medium text-gray-700">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="alamat" 
                            wire:model="alamat"
                            rows="3"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        ></textarea>
                        @error('alamat') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <hr class="my-6">

            <!-- Data Pendidikan -->
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-800">Data Pendidikan</h2>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="asal_sekolah" class="block mb-2 text-sm font-medium text-gray-700">
                            Asal Sekolah <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="asal_sekolah" 
                            wire:model="asal_sekolah"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('asal_sekolah') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="jurusan_pilihan" class="block mb-2 text-sm font-medium text-gray-700">
                            Jurusan Pilihan <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="jurusan_pilihan" 
                            wire:model="jurusan_pilihan"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Teknik Elektro">Teknik Elektro</option>
                            <option value="Teknik Sipil">Teknik Sipil</option>
                            <option value="Kedokteran">Kedokteran</option>
                            <option value="Ekonomi">Ekonomi</option>
                            <option value="Hukum">Hukum</option>
                        </select>
                        @error('jurusan_pilihan') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <hr class="my-6">

            <!-- Status -->
            <div class="mb-6">
                <h2 class="mb-4 text-lg font-semibold text-gray-800">Status Pendaftaran</h2>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="status_test" class="block mb-2 text-sm font-medium text-gray-700">
                            Status Test <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="status_test" 
                            wire:model="status_test"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="belum">Belum Test</option>
                            <option value="sudah">Sudah Test</option>
                        </select>
                        @error('status_test') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="status_kelulusan" class="block mb-2 text-sm font-medium text-gray-700">
                            Status Kelulusan <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="status_kelulusan" 
                            wire:model="status_kelulusan"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                            <option value="belum">Belum Diumumkan</option>
                            <option value="lulus">Lulus</option>
                            <option value="tidak_lulus">Tidak Lulus</option>
                        </select>
                        @error('status_kelulusan') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('admin.calon-mahasiswa.index') }}" class="px-6 py-3 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Batal
                </a>
                <button 
                    type="submit"
                    class="px-6 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Update Data
                </button>
            </div>
        </form>
    </div>
</div>