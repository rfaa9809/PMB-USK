<?php

namespace App\Livewire\Admin\CalonMahasiswa;

use App\Models\CalonMahasiswa;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingDeletion = false;
    public $deletingId = null;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmingDeletion = true;
        $this->deletingId = $id;
    }

    public function delete()
    {
        $calon = CalonMahasiswa::findOrFail($this->deletingId);
        $calon->user->delete(); // Hapus user sekaligus (cascade ke calon_mahasiswa)

        $this->confirmingDeletion = false;
        $this->deletingId = null;

        session()->flash('message', 'Data berhasil dihapus!');
    }

    public function render()
    {
        $calonMahasiswas = CalonMahasiswa::with('user')
            ->when($this->search, function($query) {
                $query->where('nama_lengkap', 'like', '%'.$this->search.'%')
                      ->orWhere('nomer_test', 'like', '%'.$this->search.'%')
                      ->orWhere('nik', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.calon-mahasiswa.index', [
            'calonMahasiswas' => $calonMahasiswas
        ]);
    }
}