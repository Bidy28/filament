<?php

namespace App\Filament\Resources\Entrees\Pages;

use App\Filament\Resources\Entrees\EntreeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEntree extends EditRecord
{
    protected static string $resource = EntreeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
