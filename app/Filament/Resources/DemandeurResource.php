<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DemandeurResource\Pages;
use App\Filament\Resources\DemandeurResource\RelationManagers;
use App\Models\Demandeur;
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


class DemandeurResource extends Resource
{
    protected static ?string $model = Demandeur::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Demandeurs';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            TextInput::make('nom')->required(),
            TextInput::make('prenom')->required(),
            TextInput::make('service')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('nom')->sortable()->searchable(),
            TextColumn::make('prenom')->sortable()->searchable(),
            TextColumn::make('service'),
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
            'index' => Pages\ListDemandeurs::route('/'),
            'create' => Pages\CreateDemandeur::route('/create'),
            'edit' => Pages\EditDemandeur::route('/{record}/edit'),
        ];
    }
}
