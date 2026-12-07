<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __invoke(Request $request, string $kunci)
    {
        $benar = (string) config('services.wa.webhook_key');
        abort_unless($benar !== '' && hash_equals($benar, $kunci), 404);

        $status = strtolower((string) ($request->input('status') ?: $request->input('state')));
        $ubah = match (true) {
            in_array($status, ['sent', 'delivered', 'received', 'read']) => ['status_kirim' => 'terkirim'],
            in_array($status, ['cancel', 'reject', 'rejected']) => ['status_kirim' => 'gagal', 'percobaan' => 3],
            default => null,
        };

        if ($ubah && $request->filled('id')) {
            Notifikasi::where('id_pesan', (string) $request->input('id'))
                ->where('status_kirim', 'antre')
                ->update($ubah);
        }

        return response()->noContent();
    }
}
