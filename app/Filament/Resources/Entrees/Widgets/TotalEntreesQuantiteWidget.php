<?php

namespace App\Filament\Resources\Entrees\Widgets;

use App\Models\Entree;
use Filament\Widgets\Widget;

class TotalEntreesQuantiteWidget extends Widget
{
    protected string $view = 'filament.widgets.total-entrees-quantite-widget';

    protected function getViewData(): array
    {
        return [
            'total' => Entree::sum('quantite'),
        ];
    }
}
