<?php

namespace App\Filament\Resources\Masters\Schemas;

use App\Models\User;
use Filament\Schemas\Schema;
use App\Services\SoftlandApiService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;



class MasterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // TextInput::make('conjunto')
                //  ->label('Empresa')
                //     ->required(),
                 ////////////////llama de una api las empresas
                Select::make('conjunto')
                ->label('Empresa')
                ->options(fn() => SoftlandApiService::getEmpresas())
                ->searchable()
                ->required(),
                Toggle::make('activo')
                    ->required(),
                TextInput::make('descripcion')
                    ->label('Descripcion')
                    ->required(),
                Select::make('tipo')
                ->required()
                    ->options([
                        'sucursales' => 'Sucursales',
                        'ruta' => 'Ruta',
                        
                    ]),
                // TextInput::make('id_usuario')
                //     ->label('Usuario')
                //     ->required(),

                Select::make('id_usuario')
                ->label('Usuario')
                ->options(fn() => SoftlandApiService::getUsuarios())
                ->searchable()
                ->required(),
                // TextInput::make('id_vendedor')
                //     ->label('Vendedor')
                //     ->required(),

                ////////////////llama de una api los vendedores
                Select::make('id_vendedor')
                ->label('Vendedor')
                ->options(fn() => SoftlandApiService::getVendedores())
                ->searchable()
                ->required(),
                // TextInput::make('id_bodega')
                //     ->label('Bodega')
                //     ->required(),
                ////////////////llama de una api las bodegas
                Select::make('id_bodega')
                ->label('Bodega')
                ->options(fn() => SoftlandApiService::getBodegas())
                ->searchable()
                ->required(),
                // // TextInput::make('nivel_precio')
                // //     ->label('Lista Precio')
                // //     ->required(),
               Select::make('nivel_precio')
                ->label('Lista Precios')
                ->options(fn() => SoftlandApiService::getNivelprecios())
                ->searchable()
                ->required(),
            ]);
    }
}
