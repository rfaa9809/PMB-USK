<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'calon_mahasiswa_id',
        'soal_test_id',
        'jawaban_user',
        'is_correct',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    //relasi
    public function calonMahasiswa()
    {
        return $this->belongsTo(CalonMahasiswa::class);
    }

    public function soalTest()
    {
        return $this->belongsTo(SoalTest::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($hasil) {
            $soal = SoalTest::find($hasil->soal_test_id);
            $hasil->is_correct = ($hasil->jawaban_user === $soal->jawaban_benar);
        });
    }
}
