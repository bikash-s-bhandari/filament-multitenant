<?php

namespace App\Filament\Vendor\Resources\Stores;

use App\Filament\Vendor\Resources\Stores\Pages\CreateStore;
use App\Filament\Vendor\Resources\Stores\Pages\EditStore;
use App\Filament\Vendor\Resources\Stores\Pages\ListStores;
use App\Filament\Vendor\Resources\Stores\Schemas\StoreForm;
use App\Filament\Vendor\Resources\Stores\Tables\StoresTable;
use App\Models\Store;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;

class StoreResource extends Resource
{
    protected static ?string $model = Store::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;
    protected static string|UnitEnum|null $navigationGroup = 'Catalog';
    protected static ?int    $navigationSort  = 10;
    protected static ?string $label           = 'My stores';

    public static function form(Schema $schema): Schema
    {
        return StoreForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StoresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('vendor_id', auth()->user()->vendor?->id);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStores::route('/'),
            'create' => CreateStore::route('/create'),
            'edit' => EditStore::route('/{record}/edit'),
        ];
    }

    public static function isScopedToTenant(): bool
    {
        return false;
    }
}
