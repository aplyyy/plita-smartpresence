<?php

namespace Database\Seeders;

use App\Models\{Akun, Guru, Kehadiran, Kelas, Siswa};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;   // data palsu tidak boleh masuk server asli
        }

        if (Akun::where('username', 'operator')->exists()) {
            $this->command?->info('Data contoh sudah ada, tidak diisi ulang.');

            return;
        }

        $faker = fake('id_ID');
        $sandi = 'rahasia-lokal-123';   // hanya untuk laptop
        $nis = 1000;

        Akun::create(['username' => 'operator', 'password' => $sandi, 'peran' => 'operator']);

        foreach (range(1, 6) as $tingkat) {
            $akunGuru = Akun::create(['username' => "guru{$tingkat}", 'password' => $sandi, 'peran' => 'guru']);
            $guru = Guru::create(['id_akun' => $akunGuru->id_akun, 'nama' => $faker->name()]);
            $kelas = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => "Kelas {$tingkat}"]);

            foreach (range(1, 10) as $i) {
                $nis++;
                $akun = Akun::create(['username' => (string) $nis, 'password' => $sandi, 'peran' => 'siswa']);
                $siswa = Siswa::create([
                    'id_akun' => $akun->id_akun,
                    'id_kelas' => $kelas->id_kelas,
                    'nis' => (string) $nis,
                    'nama' => $faker->name(),
                    'no_wa_ortu' => '62800' . $faker->numerify('#######'),
                    'setuju_wa' => $faker->boolean(80),
                ]);

                foreach (range(1, 7) as $mundur) {
                    $hari = today()->subDays($mundur);
                    if ($hari->isWeekend()) {
                        continue;
                    }
                    $status = $faker->randomElement(['hadir', 'hadir', 'hadir', 'hadir', 'sakit', 'izin', 'alpa']);
                    Kehadiran::create([
                        'id_siswa' => $siswa->id_siswa,
                        'id_guru' => $guru->id_guru,
                        'tanggal' => $hari->toDateString(),
                        'jam_datang' => $status === 'hadir' ? '06:50:00' : null,
                        'jam_pulang' => $status === 'hadir' ? '12:15:00' : null,
                        'status' => $status,
                    ]);
                }
            }
        }
    }
}
