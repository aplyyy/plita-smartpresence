<?php

namespace App\Jobs;

use App\Models\Notifikasi;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;

class KirimWa implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $idNotifikasi) {}

    public function handle(WhatsAppService $wa): void
    {
        // "pesan" baris ini dulu supaya tidak dikirim dua kali
        $dapat = Notifikasi::whereKey($this->idNotifikasi)
            ->whereIn('status_kirim', ['menunggu', 'gagal'])
            ->update(['status_kirim' => 'diproses']);

        if (! $dapat) {
            return;
        }

        $n = Notifikasi::with('kehadiran.siswa')->find($this->idNotifikasi);

        try {
            $id = $wa->kirim($n->kehadiran->siswa->no_wa_ortu, $n->pesan, (string) $n->id_notifikasi);
            $n->update([
                'status_kirim' => 'antre',
                'id_pesan' => $id,
                'waktu_kirim' => now(),
                'percobaan' => $n->percobaan + 1,
                'galat' => null,
            ]);
        } catch (\Throwable $e) {
            $n->update([
                'status_kirim' => 'gagal',
                'percobaan' => $n->percobaan + 1,
                'galat' => Str::limit($e->getMessage(), 200),
            ]);
        }
    }
}
