<?php

namespace App\Filament\Resources\Reprimands\Schemas;

use App\Enums\ReprimandType;
use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ReprimandForm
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
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set): void {
                        if (! $state) {
                            return;
                        }

                        $employee = Employee::query()->find($state);
                        $set('company_id', $employee?->company_id);
                    }),
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('type')
                    ->options(ReprimandType::class)
                    ->required(),
                DatePicker::make('start_date'),
                DatePicker::make('expired_date'),
                Textarea::make('content')
                    ->columnSpanFull(),
                Textarea::make('feedback')
                    ->columnSpanFull(),
            ]);
    }
}
