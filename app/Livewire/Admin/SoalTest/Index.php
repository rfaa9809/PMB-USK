<?php

namespace App\Livewire\Admin\SoalTest;

use Livewire\Component;
use App\Models\SoalTest;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filterKategori = '';
    public $filterStatus = '';
    public $confirmingDeletion = false;
    public $deletingId = null;

    protected $queryString = ['search', 'filterKategori', 'filterStatus'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterKategori()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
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
        $soal = SoalTest::findOrFail($this->deletingId);
        $soal->delete();

        $this->confirmingDeletion = false;
        $this->deletingId = null;

        session()->flash('message', 'Soal test berhasil dihapus!');
    }

    public function toggleStatus($id)
    {
        $soal = SoalTest::findOrFail($id);
        $soal->update(['is_active' => !$soal->is_active]);

        session()->flash('message', 'Status soal test berhasil diperbarui!');
    }

    public function render()
    {
         $soalTests = SoalTest::query()
            ->when($this->search, function($query) {
                $query->where('pertanyaan', 'like', '%'.$this->search.'%');
            })
            ->when($this->filterKategori, function($query) {
                $query->where('kategori', $this->filterKategori);
            })
            ->when($this->filterStatus !== '', function($query) {
                $query->where('is_active', $this->filterStatus);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.soal-test.index', [
            'soalTests' => $soalTests
        ]);
    }
}
