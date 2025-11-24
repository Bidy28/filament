<?php

namespace App\Filament\Resources\Entrees\Widgets;

use App\Models\Entree;
use Filament\Widgets\Widget;
use Illuminate\Contracts\View\View;

class TopEntreesWidget extends Widget
{
    protected string $view = 'filament.widgets.top-entrees-widget';

    protected function getViewData(): array
    {
        return [
            'entrees' => Entree::orderByDesc('quantite')->limit(3)->get(),
        ];
    }
}
