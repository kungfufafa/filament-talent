<?php

namespace App\Filament\Resources\ChecklistTemplates\Schemas;

use App\Enums\ChecklistType;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ChecklistTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->options(ChecklistType::class)
                    ->required(),
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
                Repeater::make('items')
                    ->relationship()
                    ->schema([
                        TextInput::make('section')
                            ->maxLength(255),
                        TextInput::make('label')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ])
                    ->orderColumn('sort_order')
                    ->columns(3)
                    ->columnSpanFull()
                    ->defaultItems(0),
            ]);
    }
}
