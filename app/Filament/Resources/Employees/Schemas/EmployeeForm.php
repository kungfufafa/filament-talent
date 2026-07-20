<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Enums\EmployeeStatus;
use App\Enums\Gender;
use App\Models\Employee;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity')
                    ->columns(2)
                    ->schema([
                        TextInput::make('employee_code')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('external_talenta_id')
                            ->label('Talenta ID')
                            ->maxLength(255),
                        TextInput::make('first_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('last_name')
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('mobile_phone')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                    ])
                    ->columnSpanFull(),
                Section::make('Personal')
                    ->columns(2)
                    ->schema([
                        Select::make('gender')
                            ->options(Gender::class),
                        DatePicker::make('birth_date'),
                        TextInput::make('marital_status')
                            ->maxLength(255),
                        TextInput::make('religion')
                            ->maxLength(255),
                        TextInput::make('blood_type')
                            ->maxLength(255),
                        TextInput::make('tax_status')
                            ->maxLength(255),
                        Textarea::make('address')
                            ->columnSpanFull(),
                        Textarea::make('current_address')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Placement')
                    ->columns(2)
                    ->schema([
                        Select::make('company_id')
                            ->relationship('company', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live(),
                        Select::make('organization_id')
                            ->relationship(
                                'organization',
                                'name',
                                fn (Builder $query, Get $get): Builder => $query->when(
                                    $get('company_id'),
                                    fn (Builder $builder, mixed $companyId): Builder => $builder->where('company_id', $companyId),
                                ),
                            )
                            ->searchable()
                            ->preload(),
                        Select::make('job_position_id')
                            ->relationship(
                                'jobPosition',
                                'name',
                                fn (Builder $query, Get $get): Builder => $query->when(
                                    $get('company_id'),
                                    fn (Builder $builder, mixed $companyId): Builder => $builder->where('company_id', $companyId),
                                ),
                            )
                            ->searchable()
                            ->preload(),
                        Select::make('job_level_id')
                            ->relationship('jobLevel', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('branch_name')
                            ->maxLength(255),
                        TextInput::make('placement_detail')
                            ->maxLength(255),
                        TextInput::make('sub_organization')
                            ->maxLength(255),
                        TextInput::make('ref_note')
                            ->maxLength(255),
                        Select::make('manager_id')
                            ->label('Manager')
                            ->relationship('manager', 'first_name')
                            ->getOptionLabelFromRecordUsing(
                                fn (Employee $record): string => $record->full_name,
                            )
                            ->searchable(['first_name', 'last_name', 'employee_code'])
                            ->preload(),
                    ])
                    ->columnSpanFull(),
                Section::make('Employment')
                    ->columns(2)
                    ->schema([
                        DatePicker::make('join_date'),
                        Select::make('status')
                            ->options(EmployeeStatus::class)
                            ->default(EmployeeStatus::Active)
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
