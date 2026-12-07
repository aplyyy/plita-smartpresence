<?php

namespace App\Filament\Operator\Resources\Kelas;

use App\Filament\Operator\Resources\Kelas\Pages\CreateKelas;
use App\Filament\Operator\Resources\Kelas\Pages\EditKelas;
use App\Filament\Operator\Resources\Kelas\Pages\ListKelas;
use App\Filament\Operator\Resources\Kelas\Schemas\KelasForm;
use App\Filament\Operator\Resources\Kelas\Tables\KelasTable;
use App\Models\Kelas;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KelasResource extends Resource
{
    protected static ?string $navigationLabel = 'Data Kelas';

    protected static ?string $modelLabel = 'kelas';

    protected static ?string $pluralModelLabel = 'Data Kelas';

    protected static ?int $navigationSort = 4;

    protected static ?string $model = Kelas::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    public static function form(Schema $schema): Schema
    {
        return KelasForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KelasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKelas::route('/'),
            'create' => CreateKelas::route('/create'),
            'edit' => EditKelas::route('/{record}/edit'),
        ];
    }
}
