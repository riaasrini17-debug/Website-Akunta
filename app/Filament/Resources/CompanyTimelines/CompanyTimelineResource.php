<?php

namespace App\Filament\Resources\CompanyTimelines;

use App\Filament\Resources\CompanyTimelines\Pages\CreateCompanyTimeline;
use App\Filament\Resources\CompanyTimelines\Pages\EditCompanyTimeline;
use App\Filament\Resources\CompanyTimelines\Pages\ListCompanyTimelines;
use App\Filament\Resources\CompanyTimelines\Pages\ViewCompanyTimeline;
use App\Filament\Resources\CompanyTimelines\Schemas\CompanyTimelineForm;
use App\Filament\Resources\CompanyTimelines\Schemas\CompanyTimelineInfolist;
use App\Filament\Resources\CompanyTimelines\Tables\CompanyTimelinesTable;
use App\Models\CompanyTimeline;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CompanyTimelineResource extends Resource
{
    protected static ?string $model = CompanyTimeline::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedClock;

    protected static ?string $navigationLabel = 'Perjalanan Kami';

    protected static string|UnitEnum|null $navigationGroup =
        'Content Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Perjalanan';

    protected static ?string $pluralModelLabel = 'Perjalanan Kami';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CompanyTimelineForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CompanyTimelineInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompanyTimelinesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCompanyTimelines::route('/'),
            'create' => CreateCompanyTimeline::route('/create'),
            'view' => ViewCompanyTimeline::route('/{record}'),
            'edit' => EditCompanyTimeline::route('/{record}/edit'),
        ];
    }
}