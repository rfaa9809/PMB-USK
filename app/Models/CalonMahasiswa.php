<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalonMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'calon_mahasiswa';

    protected $fillable = [
        'user_id',
        'nomer_test',
        'nama_lengkap',
        'nik',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'asal_sekolah',
        'jurusan_pilihan',
        'status_test',
        'status_kelulusan',
        'daftar_ulang',
        'nim',
        'started_at',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'started_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hasilTests()
    {
        return $this->hasMany(HasilTest::class);
    }

    public function daftarUlang()
    {
        return $this->hasOne(DaftarUlang::class);
    }

    //helper methods
    public function sudah_test()
    {
        return $this->status_test === 'sudah';
    }

    public function lulus()
    {
        return $this->status_kelulusan === 'lulus';
    }

    public function tidakLulus()
    {
        return $this->status_kelulusan === 'tidak_lulus';
    }

    public function sudahDaftarUlang()
    {
        return $this->daftar_ulang === 'sudah';
    }

    //generate test number
    public static function generateNomerTest()
    {
        $year = date('Y');
        $lastNumber = self::whereYear('created_at', $year)
            ->latest('id')
            ->first();
        
        $number = $lastNumber ? (int)substr($lastNumber->nomer_test, -5) + 1 : 1;

        return 'TEST-' . $year . '-' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    //genrate NIM
    public function generateNim()
    {
        $year = date('Y');
        $lastNim = self::whereNotNull('nim')
            ->whereYear('created_at', $year)
            ->latest('id')
            ->first();
        
        $number = $lastNim ? (int)substr($lastNim->nim, -5) + 1 : 1;

        $this->nim = 'NIM-' . $year . '-' . str_pad($number, 5, '0', STR_PAD_LEFT);
        $this->save();

        return $this->nim;
    }

    //hitung skor soal
    public function hitungSkor()
    {
        $benar = $this->hasilTests()->where('is_correct', true)->count();
        $total = $this->hasilTests()->count();

        return $total >  0 ? ($benar / $total) * 100 : 0;
    }

}
