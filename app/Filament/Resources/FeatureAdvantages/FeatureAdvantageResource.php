<?php

namespace App\Filament\Resources\FeatureAdvantages;

use App\Filament\Resources\FeatureAdvantages\Pages\CreateFeatureAdvantage;
use App\Filament\Resources\FeatureAdvantages\Pages\EditFeatureAdvantage;
use App\Filament\Resources\FeatureAdvantages\Pages\ListFeatureAdvantages;
use App\Filament\Resources\FeatureAdvantages\Pages\ViewFeatureAdvantage;
use App\Filament\Resources\FeatureAdvantages\Schemas\FeatureAdvantageForm;
use App\Filament\Resources\FeatureAdvantages\Schemas\FeatureAdvantageInfolist;
use App\Filament\Resources\FeatureAdvantages\Tables\FeatureAdvantagesTable;
use App\Models\FeatureAdvantage;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FeatureAdvantageResource extends Resource
{
    protected static ?string $model = FeatureAdvantage::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel =
        'Mengapa Memilih Akunta';

    protected static string|UnitEnum|null $navigationGroup =
        'Produk & Fitur';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'Keunggulan';

    protected static ?string $pluralModelLabel =
        'Mengapa Memilih Akunta';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FeatureAdvantageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeatureAdvantageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeatureAdvantagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeatureAdvantages::route('/'),
            'create' => CreateFeatureAdvantage::route('/create'),
            'view' => ViewFeatureAdvantage::route('/{record}'),
            'edit' => EditFeatureAdvantage::route('/{record}/edit'),
        ];
    }
}