<?php

namespace App\Services;

use Illuminate\Support\Facades\{Http, Log};
use RuntimeException;

class WhatsAppService
{
    /** Mengembalikan id pesan dari gateway, atau melempar galat bila ditolak. */
    public function kirim(string $nomor, string $pesan, string $ref): ?string
    {
        $nomor = preg_replace('/^0/', '62', preg_replace('/\D/', '', $nomor));

        return match (config('services.wa.driver')) {
            'wablas' => $this->wablas($nomor, $pesan, $ref),
            'fonnte' => $this->fonnte($nomor, $pesan),
            default => $this->tiruan($nomor, $pesan, $ref),
        };
    }

    private function wablas(string $nomor, string $pesan, string $ref): ?string
    {
        $r = Http::timeout(10)
            ->withHeaders(['Authorization' => config('services.wablas.token') . '.' . config('services.wablas.secret')])
            ->post(config('services.wablas.url') . '/api/v2/send-message', [
                'data' => [['phone' => $nomor, 'message' => $pesan, 'ref_id' => $ref]],
            ]);

        if (! $r->successful() || ! $r->json('status')) {
            throw new RuntimeException($r->json('message') ?? 'HTTP ' . $r->status());
        }

        return $r->json('data.messages.0.id');
    }

    private function fonnte(string $nomor, string $pesan): ?string
    {
        $r = Http::timeout(10)
            ->withHeaders(['Authorization' => config('services.fonnte.token')])
            ->asForm()
            ->post('https://api.fonnte.com/send', ['target' => $nomor, 'message' => $pesan]);

        if (! $r->successful() || ! ($r->json('status') ?? $r->json('Status'))) {
            throw new RuntimeException($r->json('reason') ?? 'HTTP ' . $r->status());
        }

        return (string) $r->json('id.0');
    }

    private function tiruan(string $nomor, string $pesan, string $ref): string
    {
        Log::info('WA tiruan', compact('nomor', 'pesan'));

        return 'uji-' . $ref;
    }
}
