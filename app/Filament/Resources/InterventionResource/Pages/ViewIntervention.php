<?php

namespace App\Filament\Resources\InterventionResource\Pages;

use App\Filament\Resources\InterventionResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Actions;

class ViewIntervention extends ViewRecord
{
    protected static string $resource = InterventionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('Imprimer')
                ->icon('heroicon-o-printer')
                ->label('Imprimer')
                ->url(fn () => route('interventions.print', ['record' => $this->record->id]))
                ->openUrlInNewTab(),

            Actions\Action::make('Télécharger PDF')
            ->icon('heroicon-o-arrow-down-tray')
            ->label('Télécharger PDF')
            ->url(fn () => route('interventions.pdf', ['record' => $this->record->id]))
            ->openUrlInNewTab(),

        ];
    }
}
