<?php

namespace App\Filament\Resources\PricingPlanPeriods;

use App\Filament\Resources\PricingPlanPeriods\Pages\EditPricingPlanPeriod;
use App\Filament\Resources\PricingPlanPeriods\Pages\ListPricingPlanPeriods;
use App\Filament\Resources\PricingPlanPeriods\Pages\ViewPricingPlanPeriod;
use App\Filament\Resources\PricingPlanPeriods\Schemas\PricingPlanPeriodForm;
use App\Filament\Resources\PricingPlanPeriods\Schemas\PricingPlanPeriodInfolist;
use App\Filament\Resources\PricingPlanPeriods\Tables\PricingPlanPeriodsTable;
use App\Models\PricingPlanPeriod;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PricingPlanPeriodResource extends Resource
{
    protected static ?string $model = PricingPlanPeriod::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel =
        'Paket Harga Bulanan';

    protected static string|UnitEnum|null $navigationGroup =
        'Harga & Paket';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Paket Bulanan';

    protected static ?string $pluralModelLabel =
        'Paket Harga Bulanan';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('period', 'monthly');
    }

    public static function form(Schema $schema): Schema
    {
        return PricingPlanPeriodForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PricingPlanPeriodInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PricingPlanPeriodsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPricingPlanPeriods::route('/'),
            'view' => ViewPricingPlanPeriod::route('/{record}'),
            'edit' => EditPricingPlanPeriod::route('/{record}/edit'),
        ];
    }
}