<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\CalonMahasiswa;
use Illuminate\Support\Facades\Auth;
use App\Models\SoalTest;
use App\Models\HasilTest;
use Illuminate\Support\Facades\DB;

class TestComponent extends Component
{
    public $calonMahasiswa;
    public $soals = [];
    public $jawaban = [];
    public $currentIndex = 0;
    public $isFinished = false;
    public $hasil = null;
    public $startedAt = null;
    public $durasiMenit = 90; // Durasi tes dalam menit
    public $isStarted = false;

    //passing grade (dalam persen)
    public $passingGrade = 70;

    public function mount()
    {
        $this->calonMahasiswa = Auth::user()->calonMahasiswa;

        if ($this->calonMahasiswa && $this->calonMahasiswa->status_test === 'sudah') {
            $this->isFinished = true;
            $this->loadHasil();
            return;
        }

        // Kalau udah pernah mulai (misal refresh halaman), langsung lanjut
        if ($this->calonMahasiswa->started_at) {
            $this->startedAt = $this->calonMahasiswa->started_at->timestamp;
            $this->isStarted = true;
        }

        $this->loadSoal();
    }

    public function startTest()
    {
        if (!$this->calonMahasiswa->started_at) {
            $this->calonMahasiswa->update(['started_at' => now()]);
            $this->calonMahasiswa->refresh(); // refresh biar started_at ke-load
        }

        $this->startedAt = $this->calonMahasiswa->started_at->timestamp;
        $this->isStarted = true;
    }

    public function loadSoal()
    {
        //ambil 20 soal random yang aktif
        $this->soals = SoalTest::where('is_active', true)
            ->inRandomOrder()
            ->take(20)
            ->get()
            ->toArray();

        //inisialisasi jawaban array
        foreach ($this->soals as $index => $soal) {
            $this->jawaban[$index] = null;
        }
    }

    public function selectJawaban($jawabanuser)
    {
        $this->jawaban[$this->currentIndex] = $jawabanuser;
    }

    public function nextSoal()
    {
        if ($this->currentIndex < count($this->soals) - 1) {
            $this->currentIndex++;
        }
    }

    public function prevSoal()
    {
        if ($this->currentIndex > 0) {
            $this->currentIndex--;
        }
    }

    public function goToSoal($index)
    {
        $this->currentIndex = $index;
    }

    public function submit()
    {
        $deadline = $this->calonMahasiswa->started_at->addMinutes($this->durasiMenit);
        $waktuHabis = now()->gt($deadline);

        if ($waktuHabis) {
            // Isi jawaban kosong dengan 'X' → otomatis salah
            foreach ($this->jawaban as $index => $jawab) {
                if ($jawab === null) {
                    $this->jawaban[$index] = 'A';
                }
            }
        } else {
            // Validasi semua soal harus dijawab
            foreach ($this->jawaban as $jawab) {
                if ($jawab === null) {
                    session()->flash('error', 'Harap jawab semua soal sebelum mengirim.');
                    return;
                }
            }
        }

        DB::beginTransaction();
        try {
            $benar = 0;
            $total = count($this->soals);

            foreach ($this->soals as $index => $soal) {
                $isCorrect = $this->jawaban[$index] === $soal['jawaban_benar'];

                if ($isCorrect) $benar++;

                HasilTest::create([
                    'calon_mahasiswa_id' => $this->calonMahasiswa->id,
                    'soal_test_id' => $soal['id'],
                    'jawaban_user' => $this->jawaban[$index],
                    'is_correct' => $isCorrect,
                ]);
            }

            $skor = ($benar / $total) * 100;
            $statusKelulusan = $skor >= $this->passingGrade ? 'lulus' : 'tidak_lulus';

            $this->calonMahasiswa->update([
                'status_test' => 'sudah',
                'status_kelulusan' => $statusKelulusan,
            ]);

            DB::commit();

            $this->hasil = [
                'benar' => $benar,
                'salah' => $total - $benar,
                'total' => $total,
                'skor' => round($skor, 2),
                'status' => $statusKelulusan,
            ];

            $this->isFinished = true;
        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function loadHasil()
    {
        $hasilTests = HasilTest::where('calon_mahasiswa_id', $this->calonMahasiswa->id)->get();

        $benar = $hasilTests->where('is_correct', true)->count();
        $total = $hasilTests->count();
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
        return view('livewire.user.test-component');
    }
}
