<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Employee;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EmployeeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('employee_code'),
                TextEntry::make('external_talenta_id')
                    ->placeholder('-'),
                TextEntry::make('first_name'),
                TextEntry::make('last_name')
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('mobile_phone')
                    ->placeholder('-'),
                TextEntry::make('phone')
                    ->placeholder('-'),
                TextEntry::make('gender')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('birth_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('marital_status')
                    ->placeholder('-'),
                TextEntry::make('religion')
                    ->placeholder('-'),
                TextEntry::make('blood_type')
                    ->placeholder('-'),
                TextEntry::make('tax_status')
                    ->placeholder('-'),
                TextEntry::make('address')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('current_address')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('avatar_path')
                    ->placeholder('-'),
                TextEntry::make('company.name')
                    ->label('Company'),
                TextEntry::make('organization.name')
                    ->label('Organization')
                    ->placeholder('-'),
                TextEntry::make('jobPosition.name')
                    ->label('Job position')
                    ->placeholder('-'),
                TextEntry::make('jobLevel.name')
                    ->label('Job level')
                    ->placeholder('-'),
                TextEntry::make('branch_name')
                    ->placeholder('-'),
                TextEntry::make('placement_detail')
                    ->placeholder('-'),
                TextEntry::make('sub_organization')
                    ->placeholder('-'),
                TextEntry::make('ref_note')
                    ->placeholder('-'),
                TextEntry::make('join_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('manager.id')
                    ->label('Manager')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Employee $record): bool => $record->trashed()),
            ]);
    }
}
