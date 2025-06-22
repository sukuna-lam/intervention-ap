<?php

namespace App\Filament\Resources\InterventionResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use App\Models\Intervention;


class InterventionStats extends BaseWidget
{

    protected function getStats(): array
    {
        $total = Intervention::count();
        $resolus = Intervention::where('probleme_resolu', true)->count();
        $non_resolus = $total - $resolus;

        $taux = $total > 0 ? round(($resolus / $total) * 100, 2) : 0;

        $ceMois = Intervention::whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year)
                              ->count();

        return [
            Card::make('Total interventions', $total),
            Card::make('Résolues', $resolus)
                ->description('Interventions terminées')
                ->color('success'),   // Vert
            Card::make('Non résolues', $non_resolus)
                ->description('En attente de résolution')
                ->color('danger'),    // Rouge
            Card::make('Taux de résolution (%)', $taux.'%')
                ->color($taux > 50 ? 'success' : 'warning'), // Vert si > 50%, sinon orange
            Card::make('Ce mois', $ceMois),
        ];
    }

    
}
