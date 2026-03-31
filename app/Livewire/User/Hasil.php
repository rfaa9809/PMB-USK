<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\CalonMahasiswa;
use Illuminate\Support\Facades\Auth;
use App\Models\HasilTest;

class Hasil extends Component
{
    public $calonMahasiswa;
    public $hasil = null;

    public function mount()
    {
        $this->calonMahasiswa = Auth::user()->calonMahasiswa;
        if ($this->calonMahasiswa) {
            $this->loadHasil();
        }
    }

    public function loadHasil()
    {
        $hasilTests = HasilTest::where('calon_mahasiswa_id', $this->calonMahasiswa->id)->get();

        $benar = $hasilTests->where('is_correct', true)->count();
        $total = $hasilTests->count();
        
        if ($total === 0) {
            return;
        }

        $skor = $total > 0 ? ($benar / $total) * 100 : 0;

        $this->hasil = [
            'benar' => $benar,
            'salah' => $total - $benar,
            'total' => $total,
            'skor' => round($skor, 2),
            'status' => $this->calonMahasiswa->status_kelulusan,
        ];
    }

    public function render()
    {
        return view('livewire.user.hasil');
    }
}
