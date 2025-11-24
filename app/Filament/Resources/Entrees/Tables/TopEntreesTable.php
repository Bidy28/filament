<?php

namespace App\Filament\Resources\Entrees\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Illuminate\Database\Eloquent\Builder;

class TopEntreesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(fn (Builder $query) => $query->orderByDesc('quantite')->limit(3))
            ->columns([
                TextColumn::make('nom')
                    ->label('Nom'),
                TextColumn::make('quantite')
                    ->label('Quantité'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
