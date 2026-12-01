<?php

namespace App\Filament\Resources\TripRequests;

use App\Filament\Resources\TripRequests\Pages\EditTripRequest;
use App\Filament\Resources\TripRequests\Pages\ListTripRequests;
use App\Filament\Resources\TripRequests\Pages\ViewTripRequest;
use App\Filament\Resources\TripRequests\Schemas\TripRequestForm;
use App\Filament\Resources\TripRequests\Schemas\TripRequestInfolist;
use App\Filament\Resources\TripRequests\Tables\TripRequestsTable;
use App\Models\TripRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Booking / trip requests from the website forms ("Inquiries").
 */
class TripRequestResource extends Resource
{
    protected static ?string $model = TripRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Bookings';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Inquiries';

    protected static ?string $modelLabel = 'inquiry';

    protected static ?string $pluralModelLabel = 'inquiries';

    protected static ?string $recordTitleAttribute = 'name';

    /** Inquiries only come from the website forms. */
    public static function canCreate(): bool
    {
        return false;
    }

    /** Number of new inquiries, shown next to the menu item. */
    public static function getNavigationBadge(): ?string
    {
        $count = TripRequest::where('status', 'new')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return TripRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TripRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TripRequestsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTripRequests::route('/'),
            'view' => ViewTripRequest::route('/{record}'),
            'edit' => EditTripRequest::route('/{record}/edit'),
        ];
    }
}
