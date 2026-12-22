<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail_path')
                    ->label('Capa')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(null),
                TextColumn::make('name')->label('Nome')->searchable()->sortable(),
                TextColumn::make('category.name')->label('Categoria')->sortable(),
                TextColumn::make('sku')->label('SKU')->toggleable(),
                TextColumn::make('price_cents')
                    ->label('Preço')
                    ->formatStateUsing(fn (?int $state): string => 'R$ '.number_format(($state ?? 0) / 100, 2, ',', '.'))
                    ->sortable(),
                TextColumn::make('stock')->label('Estoque')->sortable(),
                IconColumn::make('is_active')->label('Ativo')->boolean(),
                IconColumn::make('is_featured')->label('Destaque')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
