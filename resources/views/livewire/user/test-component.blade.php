<div>
    @if(Auth::user()->calonMahasiswa->nama_lengkap && Auth::user()->calonMahasiswa->nik)

        @if(!$isFinished)

            @if(!$isStarted)
                {{-- ===================== --}}
                {{-- HALAMAN KONFIRMASI    --}}
                {{-- ===================== --}}
                <div class="p-8 text-center bg-white rounded-lg shadow">
                    <h2 class="mb-4 text-2xl font-bold text-gray-900">Konfirmasi Test Seleksi</h2>
                    <p class="mb-6 text-gray-600">Apakah Anda yakin ingin memulai test seleksi sekarang? Pastikan Anda berada di tempat yang tenang dan memiliki koneksi internet yang stabil.</p>
                    <button 
                        wire:click="startTest" 
                        class="px-6 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700"
                    >
                        Mulai Test Sekarang
                    </button>
                </div>

            @else
                {{-- ===================== --}}
                {{-- TEST SEDANG BERJALAN  --}}
                {{-- ===================== --}}

                {{-- Timer --}}
                <div class="flex items-center justify-between p-4 mb-4 bg-white rounded-lg shadow"
                    x-data="{
                        startedAt: {{ $startedAt }},
                        durasiDetik: {{ $durasiMenit * 60 }},
                        display: '--:--',
                        init() {
                            const deadlineDetik = this.startedAt + this.durasiDetik;
                            const interval = setInterval(() => {
                                const sekarang = Math.floor(Date.now() / 1000);
                                const sisaDetik = deadlineDetik - sekarang;

                                if (sisaDetik <= 0) {
                                    clearInterval(interval);
                                    this.display = '00:00';
                                    $wire.submit();
                                    return;
                                }

                                const menit = Math.floor(sisaDetik / 60);
                                const detik = sisaDetik % 60;
                                this.display = String(menit).padStart(2, '0') + ':' + String(detik).padStart(2, '0');

                                if (sisaDetik <= 300) {
                                    document.getElementById('timer').classList.remove('bg-blue-600');
                                    document.getElementById('timer').classList.add('bg-red-600');
                                }
                            }, 1000);
                        }
                    }"
                >
                    <span class="text-sm font-medium text-gray-600">Sisa Waktu</span>
                    <div 
                        id="timer" 
                        class="px-4 py-2 font-mono text-xl font-bold text-white bg-blue-600 rounded-lg"
                        x-text="display"
                    ></div>
                </div>

                {{-- Header --}}
                <div class="mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Test Seleksi</h1>
                            <p class="text-gray-600">Jawab semua pertanyaan dengan teliti</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Soal</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $currentIndex + 1 }} / {{ count($soals) }}</p>
                        </div>
                    </div>
                </div>

                {{-- Error --}}
                @if(session()->has('error'))
                    <div class="p-4 mb-4 text-red-800 bg-red-100 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @if(count($soals) > 0)
                    {{-- Soal --}}
                    <div class="p-6 mb-6 bg-white rounded-lg shadow">
                        <div class="mb-4">
                            <span class="inline-flex px-3 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                                {{ ucwords(str_replace('_', ' ', $soals[$currentIndex]['kategori'])) }}
                            </span>
                        </div>

                        <h2 class="mb-6 text-lg font-semibold text-gray-900">
                            {{ $soals[$currentIndex]['pertanyaan'] }}
                        </h2>

                        <div class="space-y-3" wire:key="soal-{{ $currentIndex }}">
                            @foreach(['A' => $soals[$currentIndex]['pilihan_a'], 'B' => $soals[$currentIndex]['pilihan_b'], 'C' => $soals[$currentIndex]['pilihan_c'], 'D' => $soals[$currentIndex]['pilihan_d']] as $key => $pilihan)
                                <label class="flex items-start p-4 border-2 rounded-lg cursor-pointer transition {{ $jawaban[$currentIndex] === $key ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-300' }}">
                                    <input 
                                        type="radio" 
                                        name="jawaban_{{ $currentIndex }}"
                                        value="{{ $key }}"
                                        wire:click="selectJawaban('{{ $key }}')"
                                        {{ $jawaban[$currentIndex] === $key ? 'checked' : '' }}
                                        class="w-5 h-5 mt-0.5 text-blue-600 focus:ring-blue-500"
                                    >
                                    <span class="ml-3 text-gray-900">
                                        <span class="font-semibold">{{ $key }}.</span> {{ $pilihan }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Navigasi --}}
                    <div class="flex items-center justify-between mb-6">
                        <button 
                            wire:click="prevSoal"
                            @if($currentIndex === 0) disabled @endif
                            class="px-6 py-3 text-white bg-gray-600 rounded-lg hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            ← Sebelumnya
                        </button>

                        @if($currentIndex === count($soals) - 1)
                            <button 
                                wire:click="submit"
                                class="px-6 py-3 text-white bg-green-600 rounded-lg hover:bg-green-700"
                            >
                                Selesai & Lihat Hasil
                            </button>
                        @else
                            <button 
                                wire:click="nextSoal"
                                class="px-6 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700"
                            >
                                Selanjutnya →
                            </button>
                        @endif
                    </div>

                    {{-- Nomor Soal Navigator --}}
                    <div class="p-6 bg-white rounded-lg shadow">
                        <h3 class="mb-4 text-sm font-semibold text-gray-700">Navigasi Soal</h3>
                        <div class="grid grid-cols-10 gap-2">
                            @foreach($soals as $index => $soal)
                                <button 
                                    wire:click="goToSoal({{ $index }})"
                                    class="flex items-center justify-center w-10 h-10 text-sm font-semibold rounded-lg transition
                                        {{ $currentIndex === $index ? 'bg-blue-600 text-white' : ($jawaban[$index] !== null ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600') }}"
                                >
                                    {{ $index + 1 }}
                                </button>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-4 mt-4 text-xs text-gray-600">
                            <div class="flex items-center">
                                <div class="w-4 h-4 mr-2 bg-blue-600 rounded"></div>
                                <span>Sedang dikerjakan</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 mr-2 bg-green-100 rounded"></div>
                                <span>Sudah dijawab</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 mr-2 bg-gray-100 rounded"></div>
                                <span>Belum dijawab</span>
                            </div>
                        </div>
                    </div>

                @else
                    <div class="p-8 text-center bg-white rounded-lg shadow">
                        <p class="text-gray-600">Tidak ada soal test yang tersedia saat ini.</p>
                    </div>
                @endif
                {{-- END count soals --}}

            @endif
            {{-- END isStarted --}}

        @else
            {{-- ===================== --}}
            {{-- HASIL TEST            --}}
            {{-- ===================== --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Hasil Test</h1>
                <p class="text-gray-600">Berikut adalah hasil test Anda</p>
            </div>

            @if($hasil)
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
                        <h2 class="mb-2 text-3xl font-bold text-red-600">MOHON MAAF</h2>
                        <p class="text-lg text-gray-700">Anda Belum Berhasil Kali Ini</p>
                    @endif
                </div>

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
                                Mohon maaf, Anda belum mencapai nilai minimum ({{ $passingGrade }}%). 
                                Terima kasih telah mengikuti test seleksi PMB USK.
                            </p>
                        </div>
                    @endif
                </div>
            @endif

        @endif
        {{-- END isFinished --}}

    @else
        {{-- ===================== --}}
        {{-- AKSES DITOLAK         --}}
        {{-- ===================== --}}
        <div class="p-8 text-center bg-white rounded-lg shadow">
            <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 bg-red-100 rounded-full">
                <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h2 class="mb-2 text-2xl font-bold text-gray-900">Akses Ditolak</h2>
            <p class="mb-4 text-gray-600">Silahkan isi data diri terlebih dahulu.</p>
            <a href="{{ route('user.profil') }}" class="inline-block px-6 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                Isi Data Diri
            </a>
        </div>
    @endif
    {{-- END nama_lengkap && nik --}}

</div>