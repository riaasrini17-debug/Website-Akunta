<?php

namespace App\Filament\Resources\FeatureSettings;

use App\Filament\Resources\FeatureSettings\Pages\CreateFeatureSetting;
use App\Filament\Resources\FeatureSettings\Pages\EditFeatureSetting;
use App\Filament\Resources\FeatureSettings\Pages\ListFeatureSettings;
use App\Filament\Resources\FeatureSettings\Pages\ViewFeatureSetting;
use App\Filament\Resources\FeatureSettings\Schemas\FeatureSettingForm;
use App\Filament\Resources\FeatureSettings\Schemas\FeatureSettingInfolist;
use App\Filament\Resources\FeatureSettings\Tables\FeatureSettingsTable;
use App\Models\FeatureSetting;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FeatureSettingResource extends Resource
{
    protected static ?string $model = FeatureSetting::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel =
        'Pengaturan & Akses';

    protected static string|UnitEnum|null $navigationGroup =
        'Produk & Fitur';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel =
        'Pengaturan';

    protected static ?string $pluralModelLabel =
        'Pengaturan & Akses';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FeatureSettingForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeatureSettingInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeatureSettingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeatureSettings::route('/'),
            'create' => CreateFeatureSetting::route('/create'),
            'view' => ViewFeatureSetting::route('/{record}'),
            'edit' => EditFeatureSetting::route('/{record}/edit'),
        ];
    }
}