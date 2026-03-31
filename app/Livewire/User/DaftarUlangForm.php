<?php

namespace App\Livewire\User;

use App\Models\DaftarUlang;
use App\Models\CalonMahasiswa;
use Livewire\Component;
use Livewire\WithFileUploads;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DaftarUlangForm extends Component
{
    use WithFileUploads;

    public $calonMahasiswa;
    public $daftarUlang;

    public $nama_lengkap;
    public $nik;
    public $tanggal_lahir;
    public $tempat_lahir;
    public $alamat;
    public $no_hp;
    public $asal_sekolah;
    public $bukti_pembayaran;
    public $foto_diri;
    public $ijazah;

    public $isLulus = false;
    public $sudahDaftarUlang = false;

    public function mount()
    {
        $this->calonMahasiswa = Auth::user()->calonMahasiswa;

        // Cek apakah lulus
        if (!$this->calonMahasiswa || $this->calonMahasiswa->status_kelulusan !== 'lulus') {
            $this->isLulus = false;
            return;
        }

        $this->isLulus = true;

        $this->nama_lengkap = $this->calonMahasiswa->nama_lengkap;
        $this->nik = $this->calonMahasiswa->nik;
        $this->tempat_lahir = $this->calonMahasiswa->tempat_lahir;
        $this->tanggal_lahir = $this->calonMahasiswa->tanggal_lahir;
        $this->alamat = $this->calonMahasiswa->alamat;
        $this->no_hp = $this->calonMahasiswa->no_hp;
        $this->asal_sekolah = $this->calonMahasiswa->asal_sekolah;

        // Cek apakah sudah daftar ulang
        $this->daftarUlang = DaftarUlang::where('calon_mahasiswa_id', $this->calonMahasiswa->id)->first();

        if ($this->daftarUlang) {
            $this->sudahDaftarUlang = true;
        }
    }

    protected function rules()
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'size:16', 'unique:calon_mahasiswa,nik,' . $this->calonMahasiswa->id, 'max:16'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:500'],
            'no_hp' => ['required', 'string', 'max:15'],
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'bukti_pembayaran' => ['required', 'image', 'max:2048'], // max 2MB
            'foto_diri' => ['required', 'image', 'max:2048'],
            'ijazah' => ['required', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // max 5MB
        ];
    }

    public function submit()
    {
        $this->validate();

        // Upload files
        $buktiPath = $this->bukti_pembayaran->store('daftar-ulang/bukti-pembayaran', 'public');
        $fotoPath = $this->foto_diri->store('daftar-ulang/foto-diri', 'public');
        $ijazahPath = $this->ijazah->store('daftar-ulang/ijazah', 'public');

        // Simpan data daftar ulang
        DaftarUlang::create([
            'calon_mahasiswa_id' => $this->calonMahasiswa->id,
            'nama_lengkap' => $this->calonMahasiswa->nama_lengkap,
            'nik' => $this->calonMahasiswa->nik,
            'tempat_lahir' => $this->calonMahasiswa->tempat_lahir,
            'tanggal_lahir' => $this->calonMahasiswa->tanggal_lahir,
            'alamat' => $this->calonMahasiswa->alamat,
            'no_hp' => $this->calonMahasiswa->no_hp,
            'asal_sekolah' => $this->calonMahasiswa->asal_sekolah,
            'bukti_pembayaran' => $buktiPath,
            'foto_diri' => $fotoPath,
            'ijazah' => $ijazahPath,
            'status_verifikasi' => 'pending',
        ]);

        session()->flash('message', 'Berkas daftar ulang berhasil diupload! Silakan tunggu verifikasi dari admin.');

        return redirect()->route('user.daftar-ulang');
    }

    public function downloadKartu()
    {
        if (!$this->daftarUlang || $this->daftarUlang->status_verifikasi !== 'verified') {
            return;
        }

        $calonMahasiswa = $this->calonMahasiswa;
        $daftarUlang = $this->daftarUlang;

        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' . urlencode($calonMahasiswa->nim);
        $qrImage = file_get_contents($qrUrl);
        $qrBase64 = 'data:image/png;base64,' . base64_encode($qrImage);

        $pdf = Pdf::loadView('livewire.user.kartu-pdf', compact('calonMahasiswa', 'daftarUlang', 'qrBase64'))
            ->setPaper([0, 0, 370, 240], 'landscape');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            'kartu-mahasiswa-' . $calonMahasiswa->nim . '.pdf'
        );
    }

    public function render()
    {
        return view('livewire.user.daftar-ulang-form');
    }
}
