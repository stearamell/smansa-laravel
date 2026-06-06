<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel siswa.
     * Jalankan dengan: php artisan migrate
     */
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();

            // ── Identitas Utama ──
            $table->string('nisn', 10)->nullable()->unique()->comment('Nomor Induk Siswa Nasional');
            $table->string('nis', 20)->nullable()->comment('Nomor Induk Sekolah');
            $table->string('nama', 150)->comment('Nama lengkap siswa');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('ttl_kota', 80)->nullable()->comment('Kota tempat lahir');
            $table->date('ttl_tgl')->nullable()->comment('Tanggal lahir');
            $table->string('agama', 30)->nullable()->default('Islam');
            $table->string('kewarganegaraan', 30)->nullable()->default('WNI');

            // ── Akademik ──
            $table->string('kelas', 20)->nullable();
            $table->enum('jurusan', ['MIPA', 'IPS', 'Bahasa'])->nullable();
            $table->year('tahun_masuk')->nullable();
            $table->enum('status', ['Aktif', 'Alumni', 'Mutasi', 'Dikeluarkan'])->default('Aktif');

            // ── Kontak Siswa ──
            $table->string('hp', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();

            // ── Orang Tua / Wali ──
            $table->string('nama_ayah', 150)->nullable();
            $table->string('nama_ibu', 150)->nullable();
            $table->string('nama_wali', 150)->nullable();
            $table->string('hp_ortu', 20)->nullable();
            $table->string('pekerjaan_ortu', 80)->nullable();

            // ── Tambahan ──
            $table->string('foto', 255)->nullable()->comment('Path foto profil');
            $table->text('catatan')->nullable();

            $table->timestamps(); // created_at & updated_at otomatis

            // Index untuk performa pencarian
            $table->index('nama');
            $table->index('kelas');
            $table->index('status');
            $table->index('tahun_masuk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
