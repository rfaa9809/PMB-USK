<?php

namespace App\Livewire\Admin\CalonMahasiswa;

use App\Models\CalonMahasiswa;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class Create extends Component
{
    // Form fields
    public $name = '';
    public $email = '';
    public $password = 'password123'; // Default password
    public $nama_lengkap = '';
    public $nik = '';
    public $jenis_kelamin = 'L';
    public $tempat_lahir = '';
    public $tanggal_lahir = '';
    public $alamat = '';
    public $no_hp = '';
    public $asal_sekolah = '';
    public $jurusan_pilihan = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'nama_lengkap' => 'required|string|max:255',
        'nik' => 'required|string|size:16|unique:calon_mahasiswa,nik',
        'jenis_kelamin' => 'required|in:L,P',
        'tempat_lahir' => 'required|string|max:255',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required|string',
        'no_hp' => 'required|string|max:15',
        'asal_sekolah' => 'required|string|max:255',
        'jurusan_pilihan' => 'required|string|max:255',
    ];

    public function save()
    {
        $this->validate();

        // Buat user dulu
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Generate nomor test
        $nomerTest = CalonMahasiswa::generateNomerTest();

        // Buat data calon mahasiswa
        CalonMahasiswa::create([
            'user_id' => $user->id,
            'nomer_test' => $nomerTest,
            'nama_lengkap' => $this->nama_lengkap,
            'nik' => $this->nik,
            'jenis_kelamin' => $this->jenis_kelamin,
            'tempat_lahir' => $this->tempat_lahir,
            'tanggal_lahir' => $this->tanggal_lahir,
            'alamat' => $this->alamat,
            'no_hp' => $this->no_hp,
            'asal_sekolah' => $this->asal_sekolah,
            'jurusan_pilihan' => $this->jurusan_pilihan,
        ]);

        session()->flash('message', 'Data calon mahasiswa berhasil ditambahkan! Nomor Test: ' . $nomerTest);
        
        return redirect()->route('admin.calon-mahasiswa.index');
    }

    public function render()
    {
        return view('livewire.admin.calon-mahasiswa.create');
    }
}