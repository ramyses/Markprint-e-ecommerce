<?php

namespace App\Filament\Resources\ArtRequests\Schemas;

use App\Enums\ArtRequestStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ArtRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label('Título')->required(),
                Select::make('status')
                    ->label('Status')
                    ->options(collect(ArtRequestStatus::cases())->mapWithKeys(
                        fn (ArtRequestStatus $status) => [$status->value => $status->label()]
                    ))
                    ->required(),
                TextInput::make('customer_name')->label('Cliente')->required(),
                TextInput::make('customer_email')->label('E-mail')->email()->required(),
                TextInput::make('customer_phone')->label('Telefone'),
                Textarea::make('briefing')->label('Briefing')->rows(6)->required()->columnSpanFull(),
                TextInput::make('quoted_price_cents')
                    ->label('Orçamento (centavos)')
                    ->numeric(),
                Textarea::make('admin_notes')->label('Notas internas')->columnSpanFull(),
                TextInput::make('reference_path')->label('Arquivo de referência')->disabled(),
            ]);
    }
}
