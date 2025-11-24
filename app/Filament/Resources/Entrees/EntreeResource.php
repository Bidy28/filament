<?php

namespace App\Filament\Resources\Entrees;

use App\Filament\Resources\Entrees\Pages\CreateEntree;
use App\Filament\Resources\Entrees\Pages\EditEntree;
use App\Filament\Resources\Entrees\Pages\ListEntrees;
use App\Filament\Resources\Entrees\Schemas\EntreeForm;
use App\Filament\Resources\Entrees\Tables\EntreesTable;
use App\Models\Entree;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EntreeResource extends Resource
{
    protected static ?string $model = Entree::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Entree';

    public static function form(Schema $schema): Schema
    {
        return EntreeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EntreesTable::configure($table);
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
            'index' => ListEntrees::route('/'),
            'create' => CreateEntree::route('/create'),
            'edit' => EditEntree::route('/{record}/edit'),
        ];
    }
}
