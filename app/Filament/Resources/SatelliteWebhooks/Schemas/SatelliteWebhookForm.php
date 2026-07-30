<?php

namespace App\Filament\Resources\SatelliteWebhooks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SatelliteWebhookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('url')
                    ->label('Webhook URL')
                    ->url()
                    ->required()
                    ->maxLength(255),
                TextInput::make('secret_token')
                    ->password()
                    ->revealable()
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
