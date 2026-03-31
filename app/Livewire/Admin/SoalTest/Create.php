<?php

namespace App\Livewire\Admin\SoalTest;

use App\Models\SoalTest;
use Livewire\Component;

class Create extends Component
{
    public $pertanyaan = '';
    public $pilihan_a = '';
    public $pilihan_b = '';
    public $pilihan_c = '';
    public $pilihan_d = '';
    public $jawaban_benar = 'A';
    public $kategori = 'pengetahuan_umum';
    public $is_active = true;

    // ✅ FIX: Update rules
    protected function rules()
    {
        return [
            'pertanyaan' => ['required', 'string', 'min:10'],
            'pilihan_a' => ['required', 'string'],
            'pilihan_b' => ['required', 'string'],
            'pilihan_c' => ['required', 'string'],
            'pilihan_d' => ['required', 'string'],
            'jawaban_benar' => ['required', 'in:A,B,C,D'],
            'kategori' => ['required', 'in:matematika,bahasa_indonesia,bahasa_inggris,pengetahuan_umum'],
            'is_active' => ['boolean'],
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        SoalTest::create([
            'pertanyaan' => $this->pertanyaan,
            'pilihan_a' => $this->pilihan_a,
            'pilihan_b' => $this->pilihan_b,
            'pilihan_c' => $this->pilihan_c,
            'pilihan_d' => $this->pilihan_d,
            'jawaban_benar' => $this->jawaban_benar,
            'kategori' => $this->kategori,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', 'Soal berhasil ditambahkan!');
        
        return redirect()->route('admin.soal-test.index');
    }

    public function render()
    {
        return view('livewire.admin.soal-test.create');
    }
}