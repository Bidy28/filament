<?php

namespace App\Filament\Resources\Entrees\Schemas;

use Filament\Schemas\Schema;

class EntreeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('nom')
                    ->label('Nom')
                    ->required(),
                \Filament\Forms\Components\TextInput::make('quantite')
                    ->label('Quantité')
                    ->numeric()
                    ->required(),
            ]);
    }
}
