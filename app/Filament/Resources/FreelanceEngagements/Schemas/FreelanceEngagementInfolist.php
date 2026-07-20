<?php

namespace App\Filament\Resources\FreelanceEngagements\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FreelanceEngagementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('company.name')
                    ->label('Company')
                    ->placeholder('-'),
                TextEntry::make('placement')
                    ->placeholder('-'),
                TextEntry::make('engagement_type'),
                TextEntry::make('contract_start')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('contract_end')
                    ->date()
                    ->placeholder('-'),
                IconEntry::make('esign_sent')
                    ->boolean(),
                TextEntry::make('stamp_duty_cost')
                    ->money()
                    ->placeholder('-'),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
