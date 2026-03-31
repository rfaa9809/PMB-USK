<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DaftarUlang extends Model
{
    use HasFactory;

    protected $table = 'daftar_ulang';

    protected $fillable = [
        'calon_mahasiswa_id',
        'bukti_pembayaran',
        'foto_diri',
        'ijazah',
        'status_verifikasi',
        'catatan_admin',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    //relasi
    public function calonMahasiswa()
    {
        return $this->belongsTo(CalonMahasiswa::class);
    }

    

    //helper methods
    public function isPending()
    {
        return $this->status_verifikasi === 'pending';
    }

    public function isVerified()
    {
        return $this->status_verifikasi === 'verified';
    }

    public function isRejected()
    {
        return $this->status_verifikasi === 'rejected';
    }

    public function verified($catatan = null)
    {
        $this->status_verifikasi = 'verified';
        $this->catatan_admin = $catatan;
        $this->verified_at = now();
        $this->save();

        $this->calonMahasiswa->update(['daftar_ulang' => 'sudah']);

        $this->calonMahasiswa->generateNim();
    }

    public function reject($catatan = null)
    {
        $this->status_verifikasi = 'rejected';
        $this->catatan_admin = $catatan;
        $this->verified_at = now();
        $this->save();
    }
}
