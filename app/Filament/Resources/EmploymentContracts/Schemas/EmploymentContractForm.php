<?php

namespace App\Filament\Resources\EmploymentContracts\Schemas;

use App\Enums\ContractStatus;
use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmploymentContractForm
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
                    ->maxLength(255),
                TextInput::make('contract_type')
                    ->label('Type (PKWT/PKWTT/Probation)')
                    ->maxLength(255),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                TextInput::make('duration')
                    ->maxLength(255),
                Select::make('approval_user_id')
                    ->relationship('approvalUser', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->options(ContractStatus::class)
                    ->default(ContractStatus::Pending)
                    ->required(),
                TextInput::make('score')
                    ->maxLength(255),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
