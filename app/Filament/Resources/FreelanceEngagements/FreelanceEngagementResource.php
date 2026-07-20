<?php

namespace App\Filament\Resources\FreelanceEngagements;

use App\Filament\Concerns\HidesFromEmployeeRole;
use App\Filament\Resources\FreelanceEngagements\Pages\CreateFreelanceEngagement;
use App\Filament\Resources\FreelanceEngagements\Pages\EditFreelanceEngagement;
use App\Filament\Resources\FreelanceEngagements\Pages\ListFreelanceEngagements;
use App\Filament\Resources\FreelanceEngagements\Pages\ViewFreelanceEngagement;
use App\Filament\Resources\FreelanceEngagements\Schemas\FreelanceEngagementForm;
use App\Filament\Resources\FreelanceEngagements\Schemas\FreelanceEngagementInfolist;
use App\Filament\Resources\FreelanceEngagements\Tables\FreelanceEngagementsTable;
use App\Models\FreelanceEngagement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FreelanceEngagementResource extends Resource
{
    use HidesFromEmployeeRole;

    protected static ?string $model = FreelanceEngagement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return FreelanceEngagementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FreelanceEngagementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FreelanceEngagementsTable::configure($table);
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
            'index' => ListFreelanceEngagements::route('/'),
            'create' => CreateFreelanceEngagement::route('/create'),
            'view' => ViewFreelanceEngagement::route('/{record}'),
            'edit' => EditFreelanceEngagement::route('/{record}/edit'),
        ];
    }
}
