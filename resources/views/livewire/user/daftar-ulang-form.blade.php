<div>
    @if(!$isLulus)
        <!-- Belum Lulus -->
        <div class="p-8 text-center bg-white rounded-lg shadow">
            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-red-100 rounded-full">
                <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h2 class="mb-2 text-2xl font-bold text-gray-900">Akses Ditolak</h2>
            <p class="mb-4 text-gray-600">Anda belum dinyatakan lulus test seleksi.</p>
            <a href="{{ route('user.dashboard') }}" class="inline-block px-6 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                Kembali ke Dashboard
            </a>
        </div>

    @elseif($sudahDaftarUlang)
        <!-- Sudah Daftar Ulang -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Status Daftar Ulang</h1>
            <p class="text-gray-600">Informasi pendaftaran ulang Anda</p>
        </div>

        <div class="p-6 bg-white rounded-lg shadow">
            <!-- Status -->
            <div class="p-6 mb-6 text-center rounded-lg {{ $daftarUlang->status_verifikasi === 'verified' ? 'bg-green-50' : ($daftarUlang->status_verifikasi === 'rejected' ? 'bg-red-50' : 'bg-yellow-50') }}">
                @if($daftarUlang->status_verifikasi === 'verified')
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-green-100 rounded-full">
                        <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="mb-2 text-2xl font-bold text-green-700">TERVERIFIKASI</h2>
                    <p class="text-green-600">Selamat! Daftar ulang Anda telah diverifikasi</p>
                    
                    @if($calonMahasiswa->nim)
                        <div class="p-6 mt-6 bg-white rounded-lg">
                            <p class="mb-2 text-sm text-gray-600">Nomor Induk Mahasiswa (NIM) Anda:</p>
                            <p class="font-mono text-4xl font-bold text-blue-600">{{ $calonMahasiswa->nim }}</p>
                        </div>
                    @endif

                    {{-- Kartu Mahasiswa --}}
                    <div class="mt-6" id="kartu-section">
                        <h3 class="mb-4 text-lg font-semibold text-gray-900">Kartu Mahasiswa</h3>
                        
                        {{-- Preview Kartu --}}
                        <div class="inline-block p-1 mb-4 rounded-xl shadow-xl bg-gradient-to-br from-blue-900 via-blue-700 to-blue-600"
                            id="kartu-print">
                            <div class="relative overflow-hidden text-white rounded-lg w-96" style="height: 240px; background: linear-gradient(135deg, #1e3a8a, #1d4ed8)">
                                
                                {{-- Dekorasi --}}
                                <div class="absolute rounded-full -top-8 -right-8 w-36 h-36 bg-white opacity-5"></div>
                                <div class="absolute rounded-full -bottom-10 -left-4 w-44 h-44 bg-white opacity-5"></div>

                                <div class="relative z-10 h-full p-4">
                                    {{-- Header --}}
                                    <div class="pb-2 mb-3 border-b border-white border-opacity-30">
                                        <p class="text-xs font-bold tracking-widest uppercase">Universitas SK</p>
                                        <p class="text-xs opacity-70">Kartu Mahasiswa — PMB {{ $calonMahasiswa->created_at->format('Y') }}</p>
                                    </div>

                                    {{-- Body --}}
                                    <div class="flex gap-3">
                                        {{-- Foto --}}
                                        <div class="flex-shrink-0 overflow-hidden border-2 border-white rounded border-opacity-50 w-20 h-20">
                                            <img src="{{ Storage::url($daftarUlang->foto_diri) }}" 
                                                class="object-cover w-full h-full">
                                        </div>

                                        {{-- Info --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="mb-1">
                                                <p class="text-xs uppercase opacity-60">Nama Lengkap</p>
                                                <p class="text-sm font-bold truncate">{{ $calonMahasiswa->nama_lengkap }}</p>
                                            </div>
                                            <div class="mb-1">
                                                <p class="text-xs uppercase opacity-60">NIK</p>
                                                <p class="text-sm font-semibold">{{ $calonMahasiswa->nik }}</p>
                                            </div>
                                            <div class="mb-1">
                                                <p class="text-xs uppercase opacity-60">Program Studi</p>
                                                <p class="text-sm font-semibold truncate">{{ $calonMahasiswa->jurusan_pilihan }}</p>
                                            </div>
                                            <div class="px-2 py-1 mt-2 rounded bg-white bg-opacity-20">
                                                <p class="text-xs opacity-70">NIM</p>
                                                <p class="font-mono text-base font-bold tracking-wider">{{ $calonMahasiswa->nim }}</p>
                                            </div>
                                        </div>

                                        {{-- QR Code --}}
                                        <div class="flex-shrink-0">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode($calonMahasiswa->nim) }}"
                                            class="w-16 h-16 p-1 bg-white rounded">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex gap-3">
                            <button wire:click="downloadKartu"
                                class="flex items-center gap-2 px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Download PDF
                        </button>
                        </div>
                    </div>

                    {{-- Script Print --}}
                    <script>
                        function printKartu() {
                            // Ambil HTML kartu
                            const kartu = document.getElementById('kartu-print').outerHTML;
                            
                            // Buka window baru khusus print
                            const win = window.open('', '_blank');
                            win.document.write(`
                                <!DOCTYPE html>
                                <html>
                                <head>
                                    <title>Kartu Mahasiswa</title>
                                    <script src="https://cdn.tailwindcss.com"><\/script>
                                    <style>
                                        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
                                        @media print {
                                            body { margin: 0; }
                                            /* Sembunyiin semua kecuali kartu */
                                        }
                                    </style>
                                </head>
                                <body>
                                    
                                    <script>
                                        window.onload = function() {
                                            window.print();
                                            window.close();
                                        }
                                    <\/script>
                                </body>
                                </html>
                            `);
                            win.document.close();
                        }
                    </script>
                



                @elseif($daftarUlang->status_verifikasi === 'rejected')
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-red-100 rounded-full">
                        <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <h2 class="mb-2 text-2xl font-bold text-red-700">DITOLAK</h2>
                    <p class="text-red-600">Daftar ulang Anda ditolak</p>
                    
                    @if($daftarUlang->catatan_admin)
                        <div class="p-4 mt-4 bg-white rounded-lg">
                            <p class="text-sm font-semibold text-gray-700">Catatan Admin:</p>
                            <p class="text-sm text-gray-600">{{ $daftarUlang->catatan_admin }}</p>
                        </div>
                    @endif

                @else
                    <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-yellow-100 rounded-full">
                        <svg class="w-12 h-12 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="mb-2 text-2xl font-bold text-yellow-700">MENUNGGU VERIFIKASI</h2>
                    <p class="text-yellow-600">Berkas Anda sedang diverifikasi oleh admin</p>
                @endif
            </div>

            <!-- Berkas yang Diupload -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="p-4 border rounded-lg">
                    <p class="mb-2 text-sm font-semibold text-gray-700">Bukti Pembayaran</p>
                    <a href="{{ Storage::url($daftarUlang->bukti_pembayaran) }}" target="_blank" class="text-blue-600 hover:underline">
                        Lihat File →
                    </a>
                </div>
                <div class="p-4 border rounded-lg">
                    <p class="mb-2 text-sm font-semibold text-gray-700">Foto Diri</p>
                    <a href="{{ Storage::url($daftarUlang->foto_diri) }}" target="_blank" class="text-blue-600 hover:underline">
                        Lihat File →
                    </a>
                </div>
                <div class="p-4 border rounded-lg">
                    <p class="mb-2 text-sm font-semibold text-gray-700">Ijazah</p>
                    <a href="{{ Storage::url($daftarUlang->ijazah) }}" target="_blank" class="text-blue-600 hover:underline">
                        Lihat File →
                    </a>
                </div>
            </div>
        </div>

    @else
        <!-- Form Daftar Ulang -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Ulang</h1>
            <p class="text-gray-600">Upload berkas persyaratan untuk melanjutkan pendaftaran</p>
        </div>

        @if (session()->has('message'))
            <div class="p-4 mb-4 text-green-800 bg-green-100 rounded-lg">
                {{ session('message') }}
            </div>
        @endif

        <div class="p-6 bg-white rounded-lg shadow">
            <!-- Info -->
            <div class="p-4 mb-6 border-l-4 border-blue-500 rounded bg-green-50">
                <h3 class="mb-2 font-semibold text-green-900">Silahkan Transfer Ke nomor Rekening:</h3>
                <p class="text-sm text-green-800">
                    Bank BCA 123-456-7890 a.n. Universitas SK <br>
                    Jumlah: Rp 500.000 <br>
                </p>
            </div>
            <div class="p-4 mb-6 border-l-4 border-blue-500 rounded bg-blue-50">
                <h3 class="mb-2 font-semibold text-blue-900">Persyaratan Berkas:</h3>
                <ul class="space-y-1 text-sm text-blue-800 list-disc list-inside">
                    <li>Bukti Pembayaran (JPG/PNG, max 2MB)</li>
                    <li>Foto Diri ukuran 4x6 (JPG/PNG, max 2MB)</li>
                    <li>Scan Ijazah/SKL (PDF/JPG/PNG, max 5MB)</li>
                </ul>
            </div>

            <form wire:submit.prevent="submit">
                <div class="space-y-6">
                    {{-- nama leng --}}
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
                        @error('nama_lengkap') 
                            <span class="text-sm text-red-500">{{ $message }}</span> 
                        @enderror
                    </div>
                    {{-- nik --}}
                    <div>
                        <label for="nik" class="block mb-2 text-sm font-medium text-gray-700">
                            NIK <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="nik" 
                            wire:model="nik"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('nik') 
                            <span class="text-sm text-red-500">{{ $message }}</span> 
                        @enderror
                    </div>
                    <!-- Bukti Pembayaran -->
                    <div>
                        <label for="bukti_pembayaran" class="block mb-2 text-sm font-medium text-gray-700">
                            Bukti Pembayaran <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="file" 
                            id="bukti_pembayaran" 
                            wire:model="bukti_pembayaran"
                            accept="image/*"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('bukti_pembayaran') 
                            <span class="text-sm text-red-500">{{ $message }}</span> 
                        @enderror
                        
                        @if($bukti_pembayaran)
                            <div class="mt-2">
                                <img src="{{ $bukti_pembayaran->temporaryUrl() }}" class="w-32 h-auto border rounded">
                            </div>
                        @endif
                    </div>

                    <!-- Foto Diri -->
                    <div>
                        <label for="foto_diri" class="block mb-2 text-sm font-medium text-gray-700">
                            Foto Diri (4x6) <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="file" 
                            id="foto_diri" 
                            wire:model="foto_diri"
                            accept="image/*"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('foto_diri') 
                            <span class="text-sm text-red-500">{{ $message }}</span> 
                        @enderror
                        
                        @if($foto_diri)
                            <div class="mt-2">
                                <img src="{{ $foto_diri->temporaryUrl() }}" class="w-32 h-auto border rounded">
                            </div>
                        @endif
                    </div>

                    <!-- Ijazah -->
                    <div>
                        <label for="ijazah" class="block mb-2 text-sm font-medium text-gray-700">
                            Scan Ijazah/SKL <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="file" 
                            id="ijazah" 
                            wire:model="ijazah"
                            accept=".pdf,image/*"
                            class="block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        @error('ijazah') 
                            <span class="text-sm text-red-500">{{ $message }}</span> 
                        @enderror
                        
                        @if(isset($isLulus) && !$isLulus)
                            <p class="mt-2 text-sm text-gray-600">File: {{ $ijazah->getClientOriginalName() }}</p>
                        @elseif(isset($sudahDaftarUlang) && $sudahDaftarUlang)
                        @endif
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end mt-6">
                    <button 
                        type="submit"
                        wire:loading.attr="disabled"
                        class="px-6 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50"
                    >
                        <span wire:loading.remove>Upload Berkas</span>
                        <span wire:loading>Uploading...</span>
                    </button>
                </div>
            </form>
        </div>
    
    @endif
    
</div>