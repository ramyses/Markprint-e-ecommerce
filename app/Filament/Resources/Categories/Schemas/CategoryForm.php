<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nome')->required()->maxLength(255),
                TextInput::make('slug')->label('Slug')->maxLength(255)->unique(ignoreRecord: true),
                Textarea::make('description')->label('Descrição')->rows(3)->columnSpanFull(),
                TextInput::make('sort_order')->label('Ordem')->numeric()->default(0),
                Toggle::make('is_active')->label('Ativa')->default(true),
            ]);
    }
}
