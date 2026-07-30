<?php

namespace App\Filament\Resources\SatelliteWebhooks;

use App\Filament\Resources\SatelliteWebhooks\Pages\CreateSatelliteWebhook;
use App\Filament\Resources\SatelliteWebhooks\Pages\EditSatelliteWebhook;
use App\Filament\Resources\SatelliteWebhooks\Pages\ListSatelliteWebhooks;
use App\Filament\Resources\SatelliteWebhooks\Pages\ViewSatelliteWebhook;
use App\Filament\Resources\SatelliteWebhooks\Schemas\SatelliteWebhookForm;
use App\Filament\Resources\SatelliteWebhooks\Schemas\SatelliteWebhookInfolist;
use App\Filament\Resources\SatelliteWebhooks\Tables\SatelliteWebhooksTable;
use App\Models\SatelliteWebhook;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use BackedEnum;
use UnitEnum;

class SatelliteWebhookResource extends Resource
{
    protected static ?string $model = SatelliteWebhook::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static string|UnitEnum|null $navigationGroup = 'Integrations';

    public static function form(Schema $schema): Schema
    {
        return SatelliteWebhookForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SatelliteWebhookInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SatelliteWebhooksTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSatelliteWebhooks::route('/'),
            'create' => CreateSatelliteWebhook::route('/create'),
            'view' => ViewSatelliteWebhook::route('/{record}'),
            'edit' => EditSatelliteWebhook::route('/{record}/edit'),
        ];
    }
}
