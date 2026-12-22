<?php

namespace App\Filament\Resources\ArtRequests\Tables;

use App\Enums\ArtRequestStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ArtRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Título')->searchable(),
                TextColumn::make('customer_name')->label('Cliente')->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ArtRequestStatus $state): string => $state->label()),
                TextColumn::make('quoted_price_cents')
                    ->label('Orçamento')
                    ->formatStateUsing(fn (?int $state): string => $state === null
                        ? '—'
                        : 'R$ '.number_format($state / 100, 2, ',', '.'),
                    ),
                TextColumn::make('created_at')->label('Criado em')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(ArtRequestStatus::cases())->mapWithKeys(
                        fn (ArtRequestStatus $status) => [$status->value => $status->label()]
                    )),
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
