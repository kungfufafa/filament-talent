<?php

namespace App\Filament\Resources\EmployeeChecklists\Schemas;

use App\Enums\ChecklistType;
use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmployeeChecklistForm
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
                Select::make('checklist_template_id')
                    ->relationship('template', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('type')
                    ->options(ChecklistType::class)
                    ->required(),
                DatePicker::make('event_date'),
                TextInput::make('resign_status')
                    ->maxLength(255),
                Repeater::make('items')
                    ->relationship()
                    ->schema([
                        TextInput::make('section')
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('label')
                            ->disabled()
                            ->dehydrated(),
                        Toggle::make('is_done')
                            ->label('Done'),
                    ])
                    ->columns(3)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columnSpanFull(),
            ]);
    }
}
