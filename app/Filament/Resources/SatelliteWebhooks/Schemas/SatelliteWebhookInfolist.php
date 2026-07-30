<?php

namespace App\Filament\Resources\SatelliteWebhooks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Schema;

class SatelliteWebhookInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('url'),
                IconEntry::make('is_active')
                    ->boolean(),
            ]);
    }
}
