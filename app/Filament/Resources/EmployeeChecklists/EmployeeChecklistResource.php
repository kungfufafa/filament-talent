<?php

namespace App\Filament\Resources\EmployeeChecklists;

use App\Filament\Concerns\HidesFromEmployeeRole;
use App\Filament\Resources\EmployeeChecklists\Pages\CreateEmployeeChecklist;
use App\Filament\Resources\EmployeeChecklists\Pages\EditEmployeeChecklist;
use App\Filament\Resources\EmployeeChecklists\Pages\ListEmployeeChecklists;
use App\Filament\Resources\EmployeeChecklists\Pages\ViewEmployeeChecklist;
use App\Filament\Resources\EmployeeChecklists\Schemas\EmployeeChecklistForm;
use App\Filament\Resources\EmployeeChecklists\Schemas\EmployeeChecklistInfolist;
use App\Filament\Resources\EmployeeChecklists\Tables\EmployeeChecklistsTable;
use App\Models\EmployeeChecklist;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class EmployeeChecklistResource extends Resource
{
    use HidesFromEmployeeRole;

    protected static ?string $model = EmployeeChecklist::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Lifecycle';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return EmployeeChecklistForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EmployeeChecklistInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmployeeChecklistsTable::configure($table);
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
            'index' => ListEmployeeChecklists::route('/'),
            'create' => CreateEmployeeChecklist::route('/create'),
            'view' => ViewEmployeeChecklist::route('/{record}'),
            'edit' => EditEmployeeChecklist::route('/{record}/edit'),
        ];
    }
}
