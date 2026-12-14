<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class GrafikStatusHariIni extends ChartWidget
{
    use SiswaTerlihat;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = ['default' => 'full', 'lg' => 1];

    protected ?string $heading = 'Status hari ini';

    protected ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $jumlah = $this->kehadiranTerlihat()->where('tanggal', today()->toDateString())
            ->pluck('status')->countBy();

        return [
            'datasets' => [[
                'data' => [
                    $jumlah->get('hadir', 0), $jumlah->get('sakit', 0), $jumlah->get('izin', 0),
                    $jumlah->get('alpa', 0), $this->siswaTerlihat()->count() - $jumlah->sum(),
                ],
                'backgroundColor' => ['#16a34a', '#f59e0b', '#2563eb', '#bb080b', '#d6d3d1'],
                'borderWidth' => 0,
            ]],
            'labels' => ['Hadir', 'Sakit', 'Izin', 'Alpa', 'Belum absen'],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '65%',
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
            'plugins' => ['legend' => ['position' => 'bottom']],
            'animation' => ['duration' => 1400, 'animateRotate' => true],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
