<?php

namespace App\Filament\Operator\Resources\Siswas;

use App\Filament\Operator\Resources\Siswas\Pages\CreateSiswa;
use App\Filament\Operator\Resources\Siswas\Pages\EditSiswa;
use App\Filament\Operator\Resources\Siswas\Pages\ListSiswas;
use App\Filament\Operator\Resources\Siswas\Schemas\SiswaForm;
use App\Filament\Operator\Resources\Siswas\Tables\SiswasTable;
use App\Models\Siswa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SiswaResource extends Resource
{
    protected static ?string $navigationLabel = 'Data Siswa';

    protected static ?string $modelLabel = 'siswa';

    protected static ?string $pluralModelLabel = 'Data Siswa';

    protected static ?int $navigationSort = 3;

    protected static ?string $model = Siswa::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    public static function form(Schema $schema): Schema
    {
        return SiswaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SiswasTable::configure($table);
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
            'index' => ListSiswas::route('/'),
            'create' => CreateSiswa::route('/create'),
            'edit' => EditSiswa::route('/{record}/edit'),
        ];
    }
}
