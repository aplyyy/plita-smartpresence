<?php

namespace App\Filament\Operator\Pages;

use Filament\Pages\Page;

class Profil extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = \Filament\Support\Icons\Heroicon::OutlinedUserCircle;
    protected static ?int $navigationSort = 9;
    protected static ?string $title = 'Profil';
    protected string $view = 'filament.profil';
}
