<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('calon_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nomer_test')->unique();
            $table->string('nama_lengkap');
            $table->string('nik', 16)->unique()->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 15)->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->string('jurusan_pilihan')->nullable();
            $table->enum('status_test', ['belum', 'sudah'])->default('belum');
            $table->enum('status_kelulusan', ['belum', 'lulus', 'tidak_lulus'])->default('belum');
            $table->enum('daftar_ulang', ['belum', 'sudah'])->default('belum');
            $table->string('nim')->nullable()->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calon_mahasiswa');
    }
};
