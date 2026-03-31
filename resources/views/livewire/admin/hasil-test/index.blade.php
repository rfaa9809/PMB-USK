<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Hasil Test & Kelulusan</h1>
        <p class="text-gray-600">Monitoring hasil test seleksi calon mahasiswa</p>
    </div>

    @if (session()->has('message'))
        <div class="p-4 mb-4 text-green-800 bg-green-100 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    <div class="overflow-hidden bg-white rounded-lg shadow">
        <div class="p-6">
            <!-- Filter & Search -->
            <div class="grid grid-cols-1 gap-4 mb-4 md:grid-cols-3">
                <div class="md:col-span-2">
                    <input 
                        type="text" 
                        wire:model.live="search" 
                        placeholder="Cari nama atau nomor test..." 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <select wire:model.live="filterStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Semua Status</option>
                        <option value="lulus">Lulus</option>
                        <option value="tidak_lulus">Tidak Lulus</option>
                    </select>
                </div>
            </div>

            <!-- Stats Summary -->
            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
                <div class="p-4 rounded-lg bg-blue-50">
                    <p class="text-sm text-blue-600">Total Sudah Test</p>
                    <p class="text-2xl font-bold text-blue-700">
                        {{ \App\Models\CalonMahasiswa::where('status_test', 'sudah')->count() }}
                    </p>
                </div>
                <div class="p-4 rounded-lg bg-green-50">
                    <p class="text-sm text-green-600">Lulus</p>
                    <p class="text-2xl font-bold text-green-700">
                        {{ \App\Models\CalonMahasiswa::where('status_kelulusan', 'lulus')->count() }}
                    </p>
                </div>
                <div class="p-4 rounded-lg bg-red-50">
                    <p class="text-sm text-red-600">Tidak Lulus</p>
                    <p class="text-2xl font-bold text-red-700">
                        {{ \App\Models\CalonMahasiswa::where('status_kelulusan', 'tidak_lulus')->count() }}
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nomor Test</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Jurusan</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Skor</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($calonMahasiswas as $calon)
                            @php
                                $hasil = $calon->hasilTests;
                                $benar = $hasil->where('is_correct', true)->count();
                                $total = $hasil->count();
                                $skor = $total > 0 ? round(($benar / $total) * 100, 2) : 0;
                            @endphp
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm text-gray-900">{{ $calon->nomer_test }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $calon->nama_lengkap }}</div>
                                    <div class="text-sm text-gray-500">{{ $calon->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">{{ $calon->jurusan_pilihan ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">
                                        <div class="font-bold text-gray-900">{{ $skor }}%</div>
                                        <div class="text-xs text-gray-500">{{ $benar }}/{{ $total }} benar</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($calon->status_kelulusan === 'lulus')
                                        <span class="inline-flex px-2 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">Lulus</span>
                                    @elseif($calon->status_kelulusan === 'tidak_lulus')
                                        <span class="inline-flex px-2 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full">Tidak Lulus</span>
                                    @else
                                        <span class="inline-flex px-2 text-xs font-semibold leading-5 text-gray-800 bg-gray-100 rounded-full">Belum Ditetapkan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                    <button wire:click="showDetail({{ $calon->id }})" class="mr-3 text-blue-600 hover:text-blue-900">
                                        Lihat Detail
                                    </button>
                                    
                                    <!-- Quick Action -->
                                    <div class="inline-flex gap-2">
                                        @if($calon->status_kelulusan !== 'lulus')
                                            <button 
                                                wire:click="updateKelulusan({{ $calon->id }}, 'lulus')"
                                                class="text-xs text-green-600 hover:text-green-900"
                                                title="Set Lulus"
                                            >
                                                ✓
                                            </button>
                                        @endif
                                        @if($calon->status_kelulusan !== 'tidak_lulus')
                                            <button 
                                                wire:click="updateKelulusan({{ $calon->id }}, 'tidak_lulus')"
                                                class="text-xs text-red-600 hover:text-red-900"
                                                title="Set Tidak Lulus"
                                            >
                                                ✗
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    @if($search || $filterStatus)
                                        Tidak ada data yang sesuai dengan filter
                                    @else
                                        Belum ada yang mengikuti test
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $calonMahasiswas->links() }}
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    @if($detailId && $detailHasil)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" wire:click="closeDetail"></div>

                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <!-- Header -->
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Detail Hasil Test</h3>
                                <p class="text-sm text-gray-600">{{ $detailHasil['calonMahasiswa']->nama_lengkap }} ({{ $detailHasil['calonMahasiswa']->nomor_test }})</p>
                            </div>
                            <button wire:click="closeDetail" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="px-6 py-4 overflow-y-auto max-h-96">
                        <!-- Summary -->
                        <div class="grid grid-cols-4 gap-4 mb-6">
                            <div class="p-4 text-center rounded-lg bg-blue-50">
                                <p class="text-sm text-blue-600">Skor</p>
                                <p class="text-2xl font-bold text-blue-700">{{ $detailHasil['skor'] }}%</p>
                            </div>
                            <div class="p-4 text-center rounded-lg bg-green-50">
                                <p class="text-sm text-green-600">Benar</p>
                                <p class="text-2xl font-bold text-green-700">{{ $detailHasil['benar'] }}</p>
                            </div>
                            <div class="p-4 text-center rounded-lg bg-red-50">
                                <p class="text-sm text-red-600">Salah</p>
                                <p class="text-2xl font-bold text-red-700">{{ $detailHasil['salah'] }}</p>
                            </div>
                            <div class="p-4 text-center rounded-lg bg-gray-50">
                                <p class="text-sm text-gray-600">Total</p>
                                <p class="text-2xl font-bold text-gray-700">{{ $detailHasil['total'] }}</p>
                            </div>
                        </div>

                        <!-- Jawaban Detail -->
                        <h4 class="mb-3 font-semibold text-gray-900">Detail Jawaban</h4>
                        <div class="space-y-3">
                            @foreach($detailHasil['hasilTests'] as $index => $hasil)
                                <div class="p-4 border rounded-lg {{ $hasil->is_correct ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }}">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <p class="mb-2 text-sm font-medium text-gray-900">
                                                {{ $index + 1 }}. {{ \Str::limit($hasil->soalTest->pertanyaan, 100) }}
                                            </p>
                                            <div class="grid grid-cols-2 gap-2 text-xs">
                                                <div>
                                                    <span class="text-gray-600">Jawaban:</span>
                                                    <span class="font-semibold {{ $hasil->is_correct ? 'text-green-700' : 'text-red-700' }}">
                                                        {{ $hasil->jawaban_user }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <span class="text-gray-600">Benar:</span>
                                                    <span class="font-semibold text-green-700">
                                                        {{ $hasil->soalTest->jawaban_benar }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            @if($hasil->is_correct)
                                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            @else
                                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <div class="flex justify-end gap-3">
                            <button wire:click="closeDetail" class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>