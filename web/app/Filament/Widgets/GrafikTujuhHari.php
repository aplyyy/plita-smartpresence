<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class GrafikTujuhHari extends ChartWidget
{
    use SiswaTerlihat;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 2];

    protected ?string $heading = 'Kehadiran 7 hari terakhir';

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $hari = collect(range(6, 0))->map(fn (int $n) => today()->subDays($n));
        $baris = $this->kehadiranTerlihat()
            ->whereBetween('tanggal', [$hari->first()->toDateString(), $hari->last()->toDateString()])
            ->get(['tanggal', 'status']);

        $seri = fn (string $label, string $warna, array $status) => [
            'label' => $label,
            'backgroundColor' => $warna,
            'borderWidth' => 0,
            'borderRadius' => 6,
            'data' => $hari->map(fn ($h) => $baris
                ->filter(fn ($k) => str_starts_with((string) $k->tanggal, $h->toDateString()))
                ->whereIn('status', $status)->count())->all(),
        ];

        return [
            'datasets' => [
                $seri('Hadir', '#16a34a', ['hadir']),
                $seri('Sakit dan izin', '#f59e0b', ['sakit', 'izin']),
                $seri('Alpa', '#bb080b', ['alpa']),
            ],
            'labels' => $hari->map(fn ($h) => $h->format('d/m'))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => ['stacked' => true, 'grid' => ['display' => false]],
                'y' => ['stacked' => true, 'beginAtZero' => true, 'ticks' => ['precision' => 0]],
            ],
            'animation' => ['duration' => 1200],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
