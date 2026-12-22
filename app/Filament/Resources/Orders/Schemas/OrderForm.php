<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pedido')
                    ->columns(2)
                    ->schema([
                        TextInput::make('number')->label('Número')->disabled(),
                        Select::make('status')
                            ->label('Status')
                            ->options(collect(OrderStatus::cases())->mapWithKeys(
                                fn (OrderStatus $status) => [$status->value => $status->label()]
                            ))
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('customer_name')->label('Cliente')->required(),
                        TextInput::make('customer_email')->label('E-mail')->email()->required(),
                        TextInput::make('customer_phone')->label('Telefone'),
                        TextInput::make('total_cents')
                            ->label('Total (centavos)')
                            ->disabled(),
                        Textarea::make('customer_notes')->label('Observações do cliente')->columnSpanFull(),
                        Textarea::make('admin_notes')->label('Notas internas')->columnSpanFull(),
                    ]),
                Section::make('Entrega')
                    ->columns(2)
                    ->schema([
                        TextInput::make('shipping_street')->label('Rua')->required(),
                        TextInput::make('shipping_number')->label('Número'),
                        TextInput::make('shipping_complement')->label('Complemento'),
                        TextInput::make('shipping_district')->label('Bairro'),
                        TextInput::make('shipping_city')->label('Cidade')->required(),
                        TextInput::make('shipping_state')->label('UF')->required()->maxLength(2),
                        TextInput::make('shipping_postal_code')->label('CEP')->required(),
                    ]),
                Section::make('Itens')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->disabled()
                            ->dehydrated(false)
                            ->schema([
                                TextInput::make('product_name')->label('Produto'),
                                TextInput::make('quantity')->label('Qtd'),
                                TextInput::make('unit_price_cents')->label('Preço unit. (centavos)'),
                                Textarea::make('custom_text')->label('Texto'),
                                TextInput::make('artwork_path')->label('Arquivo de arte'),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
