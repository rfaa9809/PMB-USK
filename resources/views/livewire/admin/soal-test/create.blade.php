<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Soal Test</h1>
        <p class="text-gray-600">Form untuk menambahkan soal test baru</p>
    </div>

    <div class="p-6 bg-white rounded-lg shadow">
        <form wire:submit.prevent="save">
            <!-- Kategori & Status -->
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2">
                <div>
                    <label for="kategori" class="block mb-2 text-sm font-medium text-gray-700">
                        Kategori Soal <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="kategori" 
                        wire:model="kategori"
                        class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="matematika">Matematika</option>
                        <option value="bahasa_indonesia">Bahasa Indonesia</option>
                        <option value="bahasa_inggris">Bahasa Inggris</option>
                        <option value="pengetahuan_umum">Pengetahuan Umum</option>
                    </select>
                    @error('kategori') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Status Soal
                    </label>
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="is_active" 
                            wire:model="is_active"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        >
                        <label for="is_active" class="ml-2 text-sm text-gray-700">
                            Aktifkan soal ini
                        </label>
                    </div>
                    @error('is_active') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Pertanyaan -->
            <div class="mb-6">
                <label for="pertanyaan" class="block mb-2 text-sm font-medium text-gray-700">
                    Pertanyaan <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="pertanyaan" 
                    wire:model="pertanyaan"
                    rows="4"
                    placeholder="Tulis pertanyaan di sini..."
                    class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                ></textarea>
                @error('pertanyaan') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Pilihan Jawaban -->
            <div class="mb-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Pilihan Jawaban</h3>
                
                <div class="space-y-4">
                    <!-- Pilihan A -->
                    <div>
                        <label for="pilihan_a" class="block mb-2 text-sm font-medium text-gray-700">
                            A. <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="pilihan_a" 
                            wire:model="pilihan_a"
                            placeholder="Pilihan A"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('pilihan_a') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Pilihan B -->
                    <div>
                        <label for="pilihan_b" class="block mb-2 text-sm font-medium text-gray-700">
                            B. <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="pilihan_b" 
                            wire:model="pilihan_b"
                            placeholder="Pilihan B"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('pilihan_b') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Pilihan C -->
                    <div>
                        <label for="pilihan_c" class="block mb-2 text-sm font-medium text-gray-700">
                            C. <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="pilihan_c" 
                            wire:model="pilihan_c"
                            placeholder="Pilihan C"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('pilihan_c') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Pilihan D -->
                    <div>
                        <label for="pilihan_d" class="block mb-2 text-sm font-medium text-gray-700">
                            D. <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="pilihan_d" 
                            wire:model="pilihan_d"
                            placeholder="Pilihan D"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('pilihan_d') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Jawaban Benar -->
            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Jawaban Benar <span class="text-red-500">*</span>
                </label>
                <div class="flex gap-4">
                    <label class="flex items-center">
                        <input 
                            type="radio" 
                            wire:model="jawaban_benar" 
                            value="A"
                            class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-gray-700 font-semibold">A</span>
                    </label>
                    <label class="flex items-center">
                        <input 
                            type="radio" 
                            wire:model="jawaban_benar" 
                            value="B"
                            class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-gray-700 font-semibold">B</span>
                    </label>
                    <label class="flex items-center">
                        <input 
                            type="radio" 
                            wire:model="jawaban_benar" 
                            value="C"
                            class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-gray-700 font-semibold">C</span>
                    </label>
                    <label class="flex items-center">
                        <input 
                            type="radio" 
                            wire:model="jawaban_benar" 
                            value="D"
                            class="w-4 h-4 text-blue-600 focus:ring-blue-500"
                        >
                        <span class="ml-2 text-gray-700 font-semibold">D</span>
                    </label>
                </div>
                @error('jawaban_benar') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4">
                <a href="{{ route('admin.soal-test.index') }}" class="px-6 py-3 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Batal
                </a>
                <button 
                    type="submit"
                    class="px-6 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Simpan Soal
                </button>
            </div>
        </form>
    </div>
</div>