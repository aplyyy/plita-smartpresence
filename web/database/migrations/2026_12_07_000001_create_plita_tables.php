<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akun', function (Blueprint $table) {
            $table->id('id_akun');
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('peran', ['operator', 'guru', 'siswa']);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        });

        Schema::create('guru', function (Blueprint $table) {
            $table->id('id_guru');
            $table->foreignId('id_akun')->unique()
                ->constrained('akun', 'id_akun')->restrictOnDelete();
            $table->string('nip', 30)->nullable()->unique();
            $table->string('nama', 100);
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->foreignId('id_guru')
                ->constrained('guru', 'id_guru')->restrictOnDelete();
            $table->string('nama_kelas', 20)->unique();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->foreignId('id_akun')->unique()
                ->constrained('akun', 'id_akun')->restrictOnDelete();
            $table->foreignId('id_kelas')
                ->constrained('kelas', 'id_kelas')->restrictOnDelete();
            $table->string('nis', 20)->unique();
            $table->string('nama', 100);
            $table->string('no_wa_ortu', 20)->nullable();
            $table->boolean('setuju_wa')->default(false);
            $table->string('kode_qr', 64)->unique();
        });

        Schema::create('kehadiran', function (Blueprint $table) {
            $table->id('id_kehadiran');
            $table->foreignId('id_siswa')
                ->constrained('siswa', 'id_siswa')->restrictOnDelete();
            $table->foreignId('id_guru')->nullable()
                ->constrained('guru', 'id_guru')->nullOnDelete();
            $table->date('tanggal');
            $table->time('jam_datang')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpa']);
            $table->string('keterangan')->nullable();

            $table->unique(['id_siswa', 'tanggal']);
            $table->index('tanggal');
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->foreignId('id_kehadiran')
                ->constrained('kehadiran', 'id_kehadiran')->cascadeOnDelete();
            $table->enum('jenis', ['datang', 'pulang']);
            $table->text('pesan');
            $table->dateTime('waktu_kirim')->nullable();
            $table->enum('status_kirim', ['menunggu', 'diproses', 'antre', 'terkirim', 'gagal'])
                ->default('menunggu');
            $table->string('id_pesan', 100)->nullable()->index();
            $table->unsignedTinyInteger('percobaan')->default(0);
            $table->string('galat')->nullable();
            $table->dateTime('dibuat_pada');

            $table->unique(['id_kehadiran', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('kehadiran');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('akun');
    }
};
