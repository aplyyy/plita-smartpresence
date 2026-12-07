<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QROutputInterface;
use Illuminate\Support\Str;

class QrService
{
    public static function buatKode(): string
    {
        return 'PLT1.' . Str::upper(Str::random(26));
    }

    public static function gambar(string $kode): string
    {
        return (new QRCode(new QROptions([
            'outputType' => QROutputInterface::GDIMAGE_PNG,
            'eccLevel' => EccLevel::M,
            'scale' => 10,
        ])))->render($kode);   // "data:image/png;base64,..."
    }

    public static function kartuPdf($siswa)
    {
        return Pdf::loadView('pdf.kartu', ['siswa' => $siswa])->setPaper('a4');
    }
}
