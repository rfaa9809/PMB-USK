<?php

namespace App\Livewire\Admin\HasilTest;

use App\Models\CalonMahasiswa;
use App\Models\HasilTest;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';
    public $detailId = null;
    public $detailHasil = null;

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
        $calonMahasiswa = CalonMahasiswa::with(['hasilTests.soalTest'])->findOrFail($id);
        
        $hasilTests = $calonMahasiswa->hasilTests;
        $benar = $hasilTests->where('is_correct', true)->count();
        $total = $hasilTests->count();
        $skor = $total > 0 ? ($benar / $total) * 100 : 0;

        $this->detailId = $id;
        $this->detailHasil = [
            'calonMahasiswa' => $calonMahasiswa,
            'hasilTests' => $hasilTests,
            'benar' => $benar,
            'salah' => $total - $benar,
            'total' => $total,
            'skor' => round($skor, 2),
        ];
    }

    public function closeDetail()
    {
        $this->detailId = null;
        $this->detailHasil = null;
    }

    public function updateKelulusan($id, $status)
    {
        $calonMahasiswa = CalonMahasiswa::findOrFail($id);
        $calonMahasiswa->update(['status_kelulusan' => $status]);

        session()->flash('message', 'Status kelulusan berhasil diupdate!');
    }

    public function render()
    {
        $calonMahasiswas = CalonMahasiswa::with('user')
            ->where('status_test', 'sudah')
            ->when($this->search, function($query) {
                $query->where('nama_lengkap', 'like', '%'.$this->search.'%')
                      ->orWhere('nomer_test', 'like', '%'.$this->search.'%');
            })
            ->when($this->filterStatus, function($query) {
                $query->where('status_kelulusan', $this->filterStatus);
            })
            ->latest('updated_at')
            ->paginate(10);

        return view('livewire.admin.hasil-test.index', [
            'calonMahasiswas' => $calonMahasiswas
        ]);
    }
}