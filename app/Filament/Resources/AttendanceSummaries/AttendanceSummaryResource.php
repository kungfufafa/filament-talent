<?php

namespace App\Filament\Resources\AttendanceSummaries;

use App\Enums\UserRole;
use App\Filament\Resources\AttendanceSummaries\Pages\CreateAttendanceSummary;
use App\Filament\Resources\AttendanceSummaries\Pages\EditAttendanceSummary;
use App\Filament\Resources\AttendanceSummaries\Pages\ListAttendanceSummaries;
use App\Filament\Resources\AttendanceSummaries\Pages\ViewAttendanceSummary;
use App\Filament\Resources\AttendanceSummaries\Schemas\AttendanceSummaryForm;
use App\Filament\Resources\AttendanceSummaries\Schemas\AttendanceSummaryInfolist;
use App\Filament\Resources\AttendanceSummaries\Tables\AttendanceSummariesTable;
use App\Models\AttendanceSummary;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AttendanceSummaryResource extends Resource
{
    protected static ?string $model = AttendanceSummary::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user?->role === UserRole::Employee && $user->employee_id) {
            $query->where('employee_id', $user->employee_id);
        }

        return $query;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->role === UserRole::Hr;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->role === UserRole::Hr;
    }

    public static function form(Schema $schema): Schema
    {
        return AttendanceSummaryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AttendanceSummaryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AttendanceSummariesTable::configure($table);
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
            'index' => ListAttendanceSummaries::route('/'),
            'create' => CreateAttendanceSummary::route('/create'),
            'view' => ViewAttendanceSummary::route('/{record}'),
            'edit' => EditAttendanceSummary::route('/{record}/edit'),
        ];
    }
}
