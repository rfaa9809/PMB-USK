<?php

namespace App\Livewire\Admin\CalonMahasiswa;

use App\Models\CalonMahasiswa;
use Livewire\Component;

class Edit extends Component
{
    public $calonMahasiswaId;
    public $calonMahasiswa;

    // Form fields
    public $name = '';
    public $email = '';
    public $nama_lengkap = '';
    public $nik = '';
    public $jenis_kelamin = 'L';
    public $tempat_lahir = '';
    public $tanggal_lahir = '';
    public $alamat = '';
    public $no_hp = '';
    public $asal_sekolah = '';
    public $jurusan_pilihan = '';
    public $status_test = 'belum';
    public $status_kelulusan = 'belum';

    public function mount($id)
    {
        $this->calonMahasiswaId = $id;
        $this->calonMahasiswa = CalonMahasiswa::with('user')->findOrFail($id);

        // Load data ke form
        $this->name = $this->calonMahasiswa->user->name;
        $this->email = $this->calonMahasiswa->user->email;
        $this->nama_lengkap = $this->calonMahasiswa->nama_lengkap;
        $this->nik = $this->calonMahasiswa->nik;
        $this->jenis_kelamin = $this->calonMahasiswa->jenis_kelamin ?? 'L';
        $this->tempat_lahir = $this->calonMahasiswa->tempat_lahir;
        $this->tanggal_lahir = $this->calonMahasiswa->tanggal_lahir ? $this->calonMahasiswa->tanggal_lahir->format('Y-m-d') : '';
        $this->alamat = $this->calonMahasiswa->alamat;
        $this->no_hp = $this->calonMahasiswa->no_hp;
        $this->asal_sekolah = $this->calonMahasiswa->asal_sekolah;
        $this->jurusan_pilihan = $this->calonMahasiswa->jurusan_pilihan;
        $this->status_test = $this->calonMahasiswa->status_test;
        $this->status_kelulusan = $this->calonMahasiswa->status_kelulusan;
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->calonMahasiswa->user_id,
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:calon_mahasiswa,nik,' . $this->calonMahasiswaId,
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'asal_sekolah' => 'required|string|max:255',
            'jurusan_pilihan' => 'required|string|max:255',
            'status_test' => 'required|in:belum,sudah',
            'status_kelulusan' => 'required|in:belum,lulus,tidak_lulus',
        ];
    }

    public function update()
    {
        $this->validate();

        // Update user data
        $this->calonMahasiswa->user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        // Update calon mahasiswa data
        $this->calonMahasiswa->update([
            'nama_lengkap' => $this->nama_lengkap,
            'nik' => $this->nik,
            'jenis_kelamin' => $this->jenis_kelamin,
            'tempat_lahir' => $this->tempat_lahir,
            'tanggal_lahir' => $this->tanggal_lahir,
            'alamat' => $this->alamat,
            'no_hp' => $this->no_hp,
            'asal_sekolah' => $this->asal_sekolah,
            'jurusan_pilihan' => $this->jurusan_pilihan,
            'status_test' => $this->status_test,
            'status_kelulusan' => $this->status_kelulusan,
        ]);

        session()->flash('message', 'Data berhasil diupdate!');
        
        return redirect()->route('admin.calon-mahasiswa.index');
    }

    public function render()
    {
        return view('livewire.admin.calon-mahasiswa.edit');
    }
}