<?php

namespace App\Filament\Resources\EmploymentContracts;

use App\Filament\Concerns\HidesFromEmployeeRole;
use App\Filament\Resources\EmploymentContracts\Pages\CreateEmploymentContract;
use App\Filament\Resources\EmploymentContracts\Pages\EditEmploymentContract;
use App\Filament\Resources\EmploymentContracts\Pages\ListEmploymentContracts;
use App\Filament\Resources\EmploymentContracts\Pages\ViewEmploymentContract;
use App\Filament\Resources\EmploymentContracts\Schemas\EmploymentContractForm;
use App\Filament\Resources\EmploymentContracts\Schemas\EmploymentContractInfolist;
use App\Filament\Resources\EmploymentContracts\Tables\EmploymentContractsTable;
use App\Models\EmploymentContract;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EmploymentContractResource extends Resource
{
    use HidesFromEmployeeRole;

    protected static ?string $model = EmploymentContract::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Lifecycle';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return EmploymentContractForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EmploymentContractInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmploymentContractsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmploymentContracts::route('/'),
            'create' => CreateEmploymentContract::route('/create'),
            'view' => ViewEmploymentContract::route('/{record}'),
            'edit' => EditEmploymentContract::route('/{record}/edit'),
        ];
    }
}
