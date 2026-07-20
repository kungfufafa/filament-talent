<?php

namespace App\Filament\Resources\FreelanceEngagements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FreelanceEngagementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('placement')
                    ->maxLength(255),
                Select::make('engagement_type')
                    ->options([
                        'freelance' => 'Freelance',
                        'part_time' => 'Part Time',
                    ])
                    ->required()
                    ->default('freelance'),
                DatePicker::make('contract_start'),
                DatePicker::make('contract_end'),
                Toggle::make('esign_sent')
                    ->default(false)
                    ->required(),
                TextInput::make('stamp_duty_cost')
                    ->numeric()
                    ->prefix('Rp'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
