<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InterventionResource\Pages;
use App\Filament\Resources\InterventionResource\RelationManagers;
use App\Models\Intervention;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;

class InterventionResource extends Resource
{
    protected static ?string $model = Intervention::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Interventions';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            TextInput::make('numero_fiche')->disabled()->label('Numéro de fiche'),
            DatePicker::make('date')->required(),
            Select::make('type_probleme')
                ->label('Type de problème')
                ->options([
                    'matériel' => 'Matériel',
                    'logiciel' => 'Logiciel',
                    'réseau' => 'Réseau',
                   // 'plusieurs' => 'plusieurs',
                    'autre' => 'Autre',
                ])->multiple()->required(),
            Textarea::make('description_probleme')->required(),
            Textarea::make('actions_realisees'),
            Toggle::make('probleme_resolu')->label('Problème résolu'),
            Textarea::make('commentaire'),
            Select::make('user_id')
                ->label("Intervenant")
                ->relationship('intervenant', 'name')
               // ->searchable()
                ->required(),
            Textarea::make('autres_intervenants'),
            Select::make('demandeur_id')
                ->label("Demandeur")
                ->relationship('demandeur', 'nom')
                //->searchable()
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('numero_fiche')->sortable()->searchable(),
            TextColumn::make('date')->date(),
            TextColumn::make('type_probleme'),
            TextColumn::make('intervenant.name')->label('Intervenant'),
            TextColumn::make('demandeur.nom')->label('Demandeur'),
            IconColumn::make('probleme_resolu')->boolean()->label('Résolu'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListInterventions::route('/'),
            'create' => Pages\CreateIntervention::route('/create'),
            'edit' => Pages\EditIntervention::route('/{record}/edit'),
            'view' => Pages\ViewIntervention::route('/{record}'),
        ];
    }
}
