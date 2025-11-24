<?php

namespace App\Filament\Resources\Entrees\Pages;

use App\Filament\Resources\Entrees\EntreeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEntrees extends ListRecords
{
    protected static string $resource = EntreeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Resources\Entrees\Widgets\TopEntreesWidget::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            \App\Filament\Resources\Entrees\Widgets\TotalEntreesQuantiteWidget::class,
        ];
    }
}
