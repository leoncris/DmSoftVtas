<?php

namespace App\Filament\Resources\Masters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MastersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('conjunto')
                    ->label('Empresa')
                    ->searchable(),
                TextColumn::make('descripcion')
                    ->label('Descripcion')
                    ->searchable(),
                TextColumn::make('tipo')
                    ->label('Tipo')
                    ->searchable(),
                TextColumn::make('id_usuario')
                    ->label('Usuario')
                    ->searchable(),
                TextColumn::make('id_vendedor')
                    ->label('Vendedor')
                    ->searchable(),
                TextColumn::make('id_bodega')
                    ->label('Bodega')
                    ->searchable(),
                TextColumn::make('nivel_precio')
                    ->label('Lista de precio')
                    ->searchable(),
                
                IconColumn::make('activo')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
