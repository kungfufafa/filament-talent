<?php

namespace App\Filament\Resources\Reprimands;

use App\Filament\Concerns\HidesFromEmployeeRole;
use App\Filament\Resources\Reprimands\Pages\CreateReprimand;
use App\Filament\Resources\Reprimands\Pages\EditReprimand;
use App\Filament\Resources\Reprimands\Pages\ListReprimands;
use App\Filament\Resources\Reprimands\Pages\ViewReprimand;
use App\Filament\Resources\Reprimands\Schemas\ReprimandForm;
use App\Filament\Resources\Reprimands\Schemas\ReprimandInfolist;
use App\Filament\Resources\Reprimands\Tables\ReprimandsTable;
use App\Models\Reprimand;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ReprimandResource extends Resource
{
    use HidesFromEmployeeRole;

    protected static ?string $model = Reprimand::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static string|UnitEnum|null $navigationGroup = 'Lifecycle';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return ReprimandForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ReprimandInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReprimandsTable::configure($table);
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
            'index' => ListReprimands::route('/'),
            'create' => CreateReprimand::route('/create'),
            'view' => ViewReprimand::route('/{record}'),
            'edit' => EditReprimand::route('/{record}/edit'),
        ];
    }
}
