<?php

namespace App\Filament\Resources\Products\Widgets;

use App\Models\OrderItem;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TopProducts extends BaseWidget
{
    protected static ?string $heading = 'Top Products';

    protected int|string|array $columnSpan = 'full';

public function table(Table $table): Table
{
    return $table
        ->query(
            OrderItem::query()
                ->selectRaw('
                    MIN(id) as id,
                    product_id,
                    SUM(quantity) as total_sold
                ')
                ->with('product')
                ->groupBy('product_id')
                ->orderByDesc('total_sold')
        )
        ->columns([
            TextColumn::make('product.name')
                ->label('Product'),

            TextColumn::make('total_sold')
                ->label('Units Sold')
                ->sortable(),
        ]);
}
}