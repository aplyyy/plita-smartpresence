<?php

use App\Jobs\KirimWa;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('wa:ulang', function () {
    // proses yang mati saat mengirim: dilepas dari "diproses" supaya ikut diulang
    Notifikasi::where('status_kirim', 'diproses')
        ->where('dibuat_pada', '<', now()->subMinutes(5))
        ->update(['status_kirim' => 'gagal', 'galat' => 'Proses terhenti, diulang.']);

    Notifikasi::where('percobaan', '<', 3)
        ->where('dibuat_pada', '>=', today())
        ->where(fn ($q) => $q->where('status_kirim', 'gagal')
            ->orWhere(fn ($q) => $q->where('status_kirim', 'menunggu')
                ->where('dibuat_pada', '<', now()->subMinutes(5))))
        ->limit(20)
        ->pluck('id_notifikasi')
        ->each(fn ($id) => KirimWa::dispatchSync($id));
});

Schedule::command('wa:ulang')->everyFiveMinutes()->withoutOverlapping();
