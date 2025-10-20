<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Usuario')
                    ->required(),
                TextInput::make('username')
                ->label('Nombre'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                Toggle::make('activo')
                ->label('Usuario activo')
                ->default(true),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
              Select::make('roles')
                    ->relationship('roles', 'name') 
                    ->multiple()
                    ->preload()
                    ->searchable(),
            ]);
    }
}
