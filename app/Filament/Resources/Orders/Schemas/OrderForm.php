<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('external_order_id')
                    ->required(),
                TextInput::make('sales_channel')
                    ->required(),
                TextInput::make('total_amount')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('ordered_at')
                    ->required(),
            ]);
    }
}
