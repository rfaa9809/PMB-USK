<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Soal Test</h1>
        <p class="text-gray-600">Update soal test yang sudah ada</p>
    </div>

    <div class="p-6 bg-white rounded-lg shadow">
        <form wire:submit.prevent="update">
            <!-- Kategori & Status -->
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2">
                <div>
                    <label for="kategori" class="block mb-2 text-sm font-medium text-gray-700">
                        Kategori <span class="text-red-500">*</span>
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
                    <label class="flex items-center">
                        <input 
                            type="checkbox" 
                            wire:model="is_active"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        >
                        <span class="ml-2 text-sm font-medium text-gray-700">Aktifkan Soal</span>
                    </label>
                    <p class="mt-1 text-xs text-gray-500">Soal yang aktif akan muncul di test</p>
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
                    class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Tulis pertanyaan di sini..."
                ></textarea>
                @error('pertanyaan') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Pilihan Jawaban -->
            <div class="mb-6">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Pilihan Jawaban</h3>
                
                <div class="space-y-4">
                    <!-- Pilihan A -->
                    <div class="flex items-start gap-4">
                        <div class="flex items-center pt-2">
                            <input 
                                type="radio" 
                                wire:model="jawaban_benar" 
                                value="A"
                                id="jawaban_a"
                                class="w-4 h-4 text-green-600 focus:ring-green-500"
                            >
                            <label for="jawaban_a" class="ml-2 text-sm font-medium text-gray-700">A</label>
                        </div>
                        <div class="flex-1">
                            <input 
                                type="text" 
                                wire:model="pilihan_a"
                                placeholder="Pilihan A"
                                class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            @error('pilihan_a') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Pilihan B -->
                    <div class="flex items-start gap-4">
                        <div class="flex items-center pt-2">
                            <input 
                                type="radio" 
                                wire:model="jawaban_benar" 
                                value="B"
                                id="jawaban_b"
                                class="w-4 h-4 text-green-600 focus:ring-green-500"
                            >
                            <label for="jawaban_b" class="ml-2 text-sm font-medium text-gray-700">B</label>
                        </div>
                        <div class="flex-1">
                            <input 
                                type="text" 
                                wire:model="pilihan_b"
                                placeholder="Pilihan B"
                                class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            @error('pilihan_b') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Pilihan C -->
                    <div class="flex items-start gap-4">
                        <div class="flex items-center pt-2">
                            <input 
                                type="radio" 
                                wire:model="jawaban_benar" 
                                value="C"
                                id="jawaban_c"
                                class="w-4 h-4 text-green-600 focus:ring-green-500"
                            >
                            <label for="jawaban_c" class="ml-2 text-sm font-medium text-gray-700">C</label>
                        </div>
                        <div class="flex-1">
                            <input 
                                type="text" 
                                wire:model="pilihan_c"
                                placeholder="Pilihan C"
                                class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            @error('pilihan_c') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Pilihan D -->
                    <div class="flex items-start gap-4">
                        <div class="flex items-center pt-2">
                            <input 
                                type="radio" 
                                wire:model="jawaban_benar" 
                                value="D"
                                id="jawaban_d"
                                class="w-4 h-4 text-green-600 focus:ring-green-500"
                            >
                            <label for="jawaban_d" class="ml-2 text-sm font-medium text-gray-700">D</label>
                        </div>
                        <div class="flex-1">
                            <input 
                                type="text" 
                                wire:model="pilihan_d"
                                placeholder="Pilihan D"
                                class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            @error('pilihan_d') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="p-4 mt-4 bg-green-50 rounded-lg">
                    <p class="text-sm text-green-800">
                        <span class="font-semibold">Jawaban yang benar:</span> 
                        <span class="font-mono text-lg">{{ $jawaban_benar }}</span>
                    </p>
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
                    Update Soal
                </button>
            </div>
        </form>
    </div>
</div>