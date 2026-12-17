<?php

namespace App\Filament\Resources\PricingComparisons;

use App\Filament\Resources\PricingComparisons\Pages\CreatePricingComparison;
use App\Filament\Resources\PricingComparisons\Pages\EditPricingComparison;
use App\Filament\Resources\PricingComparisons\Pages\ListPricingComparisons;
use App\Filament\Resources\PricingComparisons\Pages\ViewPricingComparison;
use App\Filament\Resources\PricingComparisons\Schemas\PricingComparisonForm;
use App\Filament\Resources\PricingComparisons\Schemas\PricingComparisonInfolist;
use App\Filament\Resources\PricingComparisons\Tables\PricingComparisonsTable;
use App\Models\PricingComparison;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PricingComparisonResource extends Resource
{
    protected static ?string $model = PricingComparison::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedTableCells;

    protected static ?string $navigationLabel =
        'Perbandingan Fitur Paket';

    protected static string|UnitEnum|null $navigationGroup =
        'Harga & Paket';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Perbandingan Fitur';

    protected static ?string $pluralModelLabel =
        'Perbandingan Fitur Paket';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return PricingComparisonForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PricingComparisonInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PricingComparisonsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPricingComparisons::route('/'),
            'create' => CreatePricingComparison::route('/create'),
            'view' => ViewPricingComparison::route('/{record}'),
            'edit' => EditPricingComparison::route('/{record}/edit'),
        ];
    }
}