<?php

namespace App\Filament\Operator\Resources\Akuns;

use App\Filament\Operator\Resources\Akuns\Pages\CreateAkun;
use App\Filament\Operator\Resources\Akuns\Pages\EditAkun;
use App\Filament\Operator\Resources\Akuns\Pages\ListAkuns;
use App\Filament\Operator\Resources\Akuns\Schemas\AkunForm;
use App\Filament\Operator\Resources\Akuns\Tables\AkunsTable;
use App\Models\Akun;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AkunResource extends Resource
{
    protected static ?string $navigationLabel = 'Akun';

    protected static ?string $modelLabel = 'akun';

    protected static ?string $pluralModelLabel = 'Akun';

    protected static ?int $navigationSort = 1;

    protected static ?string $model = Akun::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    public static function form(Schema $schema): Schema
    {
        return AkunForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AkunsTable::configure($table);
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
            'index' => ListAkuns::route('/'),
            'create' => CreateAkun::route('/create'),
            'edit' => EditAkun::route('/{record}/edit'),
        ];
    }
}
