<?php

namespace App\Filament\Resources\Trainings\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TrainingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('held_on'),
                TextInput::make('category')
                    ->maxLength(255),
                Textarea::make('notes')
                    ->columnSpanFull(),
                Repeater::make('participants')
                    ->relationship()
                    ->schema([
                        Select::make('employee_id')
                            ->relationship('employee', 'first_name')
                            ->getOptionLabelFromRecordUsing(fn (Employee $record): string => "{$record->employee_code} — {$record->full_name}")
                            ->searchable(['first_name', 'last_name', 'employee_code'])
                            ->preload(),
                        TextInput::make('participant_name')
                            ->maxLength(255),
                        TextInput::make('position')
                            ->maxLength(255),
                        TextInput::make('score')
                            ->numeric()
                            ->step(0.01),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->defaultItems(0),
            ]);
    }
}
