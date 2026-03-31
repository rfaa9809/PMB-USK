<?php

namespace App\Livewire\User;

use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;

class DownloadKartu extends Component
{
    public function downloadKartu()
    {
        $calonMahasiswa = $this->calonMahasiswa;
        $daftarUlang = $this->daftarUlang;

        // Validasi
        if (!$daftarUlang || $daftarUlang->status_verifikasi !== 'verified') {
            return;
        }

        $pdf = Pdf::loadView('livewire.user.kartu-pdf', compact('calonMahasiswa', 'daftarUlang', 'qrBase64'))
            ->setPaper([0, 0, 204, 323]);

        return response()->streamDownload(
            fn() => print($pdf->output()),
            'kartu-mahasiswa-' . $calonMahasiswa->nim . '.pdf'
        );
    }

    public function render()
    {
        return view('livewire.user.download-kartu');
    }
}
