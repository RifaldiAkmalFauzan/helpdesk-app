<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->default(null),
                TextInput::make('google_id')
                    ->default(null),
                \Filament\Forms\Components\Select::make('role')
                    ->required()
                    ->options(\App\Enums\UserRole::class)
                    ->default(\App\Enums\UserRole::User),
            ]);
    }
}
