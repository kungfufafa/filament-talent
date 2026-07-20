<?php

namespace App\Filament\Resources\AttendanceSummaries\Schemas;

use App\Models\Employee;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AttendanceSummaryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->relationship('employee', 'first_name')
                    ->getOptionLabelFromRecordUsing(fn (Employee $record): string => "{$record->employee_code} — {$record->full_name}")
                    ->searchable(['first_name', 'last_name', 'employee_code'])
                    ->preload()
                    ->required(),
                TextInput::make('period')
                    ->required()
                    ->maxLength(255),
                TextInput::make('late_in_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('leave_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('sick_count')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
