<?php

namespace App\Filament\Resources\PricingComparisons\Tables;

use App\Models\PricingComparison;
use App\Models\PricingPlan;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class PricingComparisonsTable
{
    public static function configure(Table $table): Table
    {
        $planColumns = PricingPlan::query()
            ->orderBy('sort_order')
            ->get()
            ->map(function (PricingPlan $plan) {

                return TextColumn::make('plan_' . $plan->id)
                    ->label($plan->short_name)
                    ->alignCenter()
                    ->state(function (PricingComparison $record) use ($plan) {

                        $value = $record->values
                            ->firstWhere('pricing_plan_id', $plan->id);

                        return match ($value?->value_type) {
                            'available' => new HtmlString(
                                '<i class="bi bi-check-circle"
                                    style="color:#16A34A;font-size:20px;"></i>'
                            ),

                            'text' => $value->value_text ?? '–',

                            default => new HtmlString(
                                '<i class="bi bi-x-circle"
                                    style="color:#DC2626;font-size:20px;"></i>'
                            ),
                        };
                    });

            })->all();

        return $table

            ->modifyQueryUsing(
                fn (Builder $query) => $query->with('values')
            )

            ->defaultSort('sort_order', 'asc')

            ->reorderable('sort_order')

            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering) => $action
                    ->button()
                    ->label($isReordering ? 'Selesai' : 'Atur Urutan')
            )

            ->columns([

                TextColumn::make('sort_order')
                    ->label('No.')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Nama Fitur')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                ...$planColumns,

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

            ])

            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])

            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(25);
    }
}