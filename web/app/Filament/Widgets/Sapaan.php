<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class Sapaan extends Widget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.sapaan';
}
