<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Verifikasi Daftar Ulang</h1>
        <p class="text-gray-600">Verifikasi berkas pendaftaran ulang calon mahasiswa</p>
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
                        <option value="pending">Pending</option>
                        <option value="verified">Terverifikasi</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
            </div>

            <!-- Stats Summary -->
            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
                <div class="p-4 rounded-lg bg-yellow-50">
                    <p class="text-sm text-yellow-600">Menunggu Verifikasi</p>
                    <p class="text-2xl font-bold text-yellow-700">
                        {{ \App\Models\DaftarUlang::where('status_verifikasi', 'pending')->count() }}
                    </p>
                </div>
                <div class="p-4 rounded-lg bg-green-50">
                    <p class="text-sm text-green-600">Terverifikasi</p>
                    <p class="text-2xl font-bold text-green-700">
                        {{ \App\Models\DaftarUlang::where('status_verifikasi', 'verified')->count() }}
                    </p>
                </div>
                <div class="p-4 rounded-lg bg-red-50">
                    <p class="text-sm text-red-600">Ditolak</p>
                    <p class="text-2xl font-bold text-red-700">
                        {{ \App\Models\DaftarUlang::where('status_verifikasi', 'rejected')->count() }}
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nomor Test</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">NIM</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Tanggal Upload</th>
                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($daftarUlangs as $daftar)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm text-gray-900">{{ $daftar->calonMahasiswa->nomer_test }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $daftar->calonMahasiswa->nama_lengkap }}</div>
                                    <div class="text-sm text-gray-500">{{ $daftar->calonMahasiswa->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($daftar->calonMahasiswa->nim)
                                        <span class="font-mono text-sm font-semibold text-blue-600">{{ $daftar->calonMahasiswa->nim }}</span>
                                    @else
                                        <span class="text-sm text-gray-400">Belum ada</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($daftar->status_verifikasi === 'verified')
                                        <span class="inline-flex px-2 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">Terverifikasi</span>
                                    @elseif($daftar->status_verifikasi === 'rejected')
                                        <span class="inline-flex px-2 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full">Ditolak</span>
                                    @else
                                        <span class="inline-flex px-2 text-xs font-semibold leading-5 text-yellow-800 bg-yellow-100 rounded-full">Pending</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $daftar->created_at->diffForHumans() }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                    <button wire:click="showDetail({{ $daftar->id }})" class="mr-3 text-blue-600 hover:text-blue-900">
                                        Lihat Berkas
                                    </button>
                                    
                                    @if($daftar->status_verifikasi === 'pending')
                                        <button wire:click="openVerifyModal({{ $daftar->id }})" class="mr-2 text-green-600 hover:text-green-900">
                                            Verifikasi
                                        </button>
                                        <button wire:click="openRejectModal({{ $daftar->id }})" class="text-red-600 hover:text-red-900">
                                            Tolak
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    @if($search || $filterStatus)
                                        Tidak ada data yang sesuai dengan filter
                                    @else
                                        Belum ada yang daftar ulang
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $daftarUlangs->links() }}
            </div>
        </div>
    </div>

    <!-- Detail Berkas Modal -->
    @if($detailId && $detailDaftar)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" wire:click="closeDetail"></div>

                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <!-- Header -->
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Detail Berkas Daftar Ulang</h3>
                                <p class="text-sm text-gray-600">{{ $detailDaftar->calonMahasiswa->nama_lengkap }} ({{ $detailDaftar->calonMahasiswa->nomor_test }})</p>
                            </div>
                            <button wire:click="closeDetail" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="px-6 py-4">
                        <!-- Info Mahasiswa -->
                        <div class="grid grid-cols-2 gap-4 p-4 mb-6 rounded-lg bg-gray-50">
                            <div>
                                <p class="text-sm text-gray-600">Nomor Test</p>
                                <p class="font-mono font-semibold text-gray-900">{{ $detailDaftar->calonMahasiswa->nomer_test }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">NIM</p>
                                <p class="font-mono font-semibold text-blue-600">{{ $detailDaftar->calonMahasiswa->nim ?? 'Belum ada' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Nama Lengkap</p>
                                <p class="font-mono font-semibold text-gray-900">{{ $detailDaftar->calonMahasiswa->nama_lengkap }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">NIK</p>
                                <p class="font-mono font-semibold text-gray-900">{{ $detailDaftar->calonMahasiswa->nik }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Alamat</p>
                                <p class="font-mono font-semibold text-gray-900">{{ $detailDaftar->calonMahasiswa->alamat }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Status Verifikasi</p>
                                <p class="font-semibold 
                                    {{ $detailDaftar->status_verifikasi === 'verified' ? 'text-green-600' : ($detailDaftar->status_verifikasi === 'rejected' ? 'text-red-600' : 'text-yellow-600') }}">
                                    {{ ucfirst($detailDaftar->status_verifikasi) }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Tanggal Upload</p>
                                <p class="font-semibold text-gray-900">{{ $detailDaftar->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        

                        <!-- Berkas -->
                        <h4 class="mb-4 font-semibold text-gray-900">Berkas yang Diupload</h4>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <!-- Bukti Pembayaran -->
                            <div class="p-4 border rounded-lg">
                                <p class="mb-2 text-sm font-semibold text-gray-700">Bukti Pembayaran</p>
                                <img src="{{ Storage::url($detailDaftar->bukti_pembayaran) }}" class="w-full mb-2 border rounded">
                                <a href="{{ Storage::url($detailDaftar->bukti_pembayaran) }}" target="_blank" class="text-sm text-blue-600 hover:underline">
                                    Buka di Tab Baru →
                                </a>
                            </div>

                            <!-- Foto Diri -->
                            <div class="p-4 border rounded-lg">
                                <p class="mb-2 text-sm font-semibold text-gray-700">Foto Diri (4x6)</p>
                                <img src="{{ Storage::url($detailDaftar->foto_diri) }}" class="w-full mb-2 border rounded">
                                <a href="{{ Storage::url($detailDaftar->foto_diri) }}" target="_blank" class="text-sm text-blue-600 hover:underline">
                                    Buka di Tab Baru →
                                </a>
                            </div>

                            <!-- Ijazah -->
                            <div class="p-4 border rounded-lg">
                                <p class="mb-2 text-sm font-semibold text-gray-700">Ijazah/SKL</p>
                                @if(pathinfo($detailDaftar->ijazah, PATHINFO_EXTENSION) === 'pdf')
                                    <div class="flex items-center justify-center h-40 bg-gray-100 rounded">
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @else
                                    <img src="{{ Storage::url($detailDaftar->ijazah) }}" class="w-full mb-2 border rounded">
                                @endif
                                <a href="{{ Storage::url($detailDaftar->ijazah) }}" target="_blank" class="text-sm text-blue-600 hover:underline">
                                    Buka di Tab Baru →
                                </a>
                            </div>
                        </div>

                        <!-- Catatan Admin -->
                        @if($detailDaftar->catatan_admin)
                            <div class="p-4 mt-4 rounded-lg bg-yellow-50">
                                <p class="mb-1 text-sm font-semibold text-gray-700">Catatan Admin:</p>
                                <p class="text-sm text-gray-600">{{ $detailDaftar->catatan_admin }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <div class="flex justify-end gap-3">
                            @if($detailDaftar->status_verifikasi === 'pending')
                                <button wire:click="openRejectModal({{ $detailDaftar->id }})" class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700">
                                    Tolak
                                </button>
                                <button wire:click="openVerifyModal({{ $detailDaftar->id }})" class="px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700">
                                    Verifikasi & Generate NIM
                                </button>
                            @else
                                <button wire:click="closeDetail" class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                    Tutup
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Verify Modal -->
    @if($showVerifyModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"></div>

                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-green-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">Verifikasi Daftar Ulang</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Dengan verifikasi ini, sistem akan otomatis generate NIM untuk mahasiswa.</p>
                                    
                                    <div class="mt-4">
                                        <label class="block mb-2 text-sm font-medium text-gray-700">Catatan (Opsional)</label>
                                        <textarea 
                                            wire:model="catatan"
                                            rows="3"
                                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                            placeholder="Catatan untuk mahasiswa..."
                                        ></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="verify" type="button" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-green-600 border border-transparent rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Verifikasi & Generate NIM
                        </button>
                        <button wire:click="$set('showVerifyModal', false)" type="button" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Reject Modal -->
    @if($showRejectModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"></div>

                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg font-medium leading-6 text-gray-900">Tolak Daftar Ulang</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Berikan alasan penolakan kepada mahasiswa.</p>
                                    
                                    <div class="mt-4">
                                        <label class="block mb-2 text-sm font-medium text-gray-700">
                                            Catatan Penolakan <span class="text-red-500">*</span>
                                        </label>
                                        <textarea 
                                            wire:model="catatan"
                                            rows="4"
                                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                            placeholder="Jelaskan alasan penolakan..."
                                        ></textarea>
                                        @error('catatan') 
                                            <span class="text-sm text-red-500">{{ $message }}</span> 
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="reject" type="button" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Tolak Daftar Ulang
                        </button>
                        <button wire:click="$set('showRejectModal', false)" type="button" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>