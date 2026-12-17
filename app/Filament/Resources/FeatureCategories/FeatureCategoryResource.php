<?php

namespace App\Filament\Resources\FeatureCategories;

use App\Filament\Resources\FeatureCategories\Pages\CreateFeatureCategory;
use App\Filament\Resources\FeatureCategories\Pages\EditFeatureCategory;
use App\Filament\Resources\FeatureCategories\Pages\ListFeatureCategories;
use App\Filament\Resources\FeatureCategories\Pages\ViewFeatureCategory;
use App\Filament\Resources\FeatureCategories\Schemas\FeatureCategoryForm;
use App\Filament\Resources\FeatureCategories\Schemas\FeatureCategoryInfolist;
use App\Filament\Resources\FeatureCategories\Tables\FeatureCategoriesTable;
use App\Models\FeatureCategory;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FeatureCategoryResource extends Resource
{
    protected static ?string $model = FeatureCategory::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedTag;

    protected static ?string $navigationLabel = 'Kategori Fitur';

    protected static string|UnitEnum|null $navigationGroup =
        'Produk & Fitur';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Kategori';

    protected static ?string $pluralModelLabel = 'Kategori Fitur';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FeatureCategoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FeatureCategoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeatureCategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeatureCategories::route('/'),
            'create' => CreateFeatureCategory::route('/create'),
            'view' => ViewFeatureCategory::route('/{record}'),
            'edit' => EditFeatureCategory::route('/{record}/edit'),
        ];
    }
}