<?php

namespace App\Livewire\Admin\DaftarUlang;

use App\Models\DaftarUlang;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $detailId = null;
    public $detailDaftar = null;

    // Modal Verifikasi/Reject
    public $showVerifyModal = false;
    public $showRejectModal = false;
    public $verifyingId = null;
    public $catatan = '';

    protected $queryString = ['search', 'filterStatus'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function showDetail($id)
    {
        $this->detailDaftar = DaftarUlang::with([
            'calonMahasiswa.user'
        ])->findOrFail($id);

        $this->detailId = $id;
    }


    public function closeDetail()
    {
        $this->detailId = null;
        $this->detailDaftar = null;
    }

    public function openVerifyModal($id)
    {
        $this->verifyingId = $id;
        $this->showVerifyModal = true;
        $this->catatan = '';
    }

    public function openRejectModal($id)
    {
        $this->verifyingId = $id;
        $this->showRejectModal = true;
        $this->catatan = '';
    }

    public function verify()
    {
        $daftarUlang = DaftarUlang::with('calonMahasiswa')->findOrFail($this->verifyingId);

        // Verify daftar ulang (akan auto generate NIM di Model)
        $daftarUlang->verified($this->catatan);

        session()->flash('message', 'Daftar ulang berhasil diverifikasi! NIM: ' . $daftarUlang->calonMahasiswa->nim);

        $this->showVerifyModal = false;
        $this->verifyingId = null;
        $this->catatan = '';

        // Refresh detail jika sedang melihat
        if ($this->detailId == $this->verifyingId) {
            $this->closeDetail();
        }
    }

    public function reject()
    {
        $this->validate([
            'catatan' => 'required|min:10'
        ], [
            'catatan.required' => 'Catatan penolakan wajib diisi',
            'catatan.min' => 'Catatan minimal 10 karakter'
        ]);

        $daftarUlang = DaftarUlang::findOrFail($this->verifyingId);
        $daftarUlang->reject($this->catatan);

        session()->flash('message', 'Daftar ulang ditolak.');

        $this->showRejectModal = false;
        $this->verifyingId = null;
        $this->catatan = '';

        // Refresh detail jika sedang melihat
        if ($this->detailId == $this->verifyingId) {
            $this->closeDetail();
        }
    }

    public function render()
    {
        $daftarUlangs = DaftarUlang::with(['calonMahasiswa.user'])
            ->when($this->search, function ($query) {
                $query->whereHas('calonMahasiswa', function ($q) {
                    $q->where('nama_lengkap', 'like', '%' . $this->search . '%')
                        ->orWhere('nomer_test', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status_verifikasi', $this->filterStatus);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.daftar-ulang.index', [
            'daftarUlangs' => $daftarUlangs
        ]);
    }
}
