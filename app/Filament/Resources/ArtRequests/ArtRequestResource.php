<?php

namespace App\Filament\Resources\ArtRequests;

use App\Filament\Resources\ArtRequests\Pages\CreateArtRequest;
use App\Filament\Resources\ArtRequests\Pages\EditArtRequest;
use App\Filament\Resources\ArtRequests\Pages\ListArtRequests;
use App\Filament\Resources\ArtRequests\Schemas\ArtRequestForm;
use App\Filament\Resources\ArtRequests\Tables\ArtRequestsTable;
use App\Models\ArtRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ArtRequestResource extends Resource
{
    protected static ?string $model = ArtRequest::class;

    protected static ?string $navigationLabel = 'Artes sob encomenda';

    protected static ?string $modelLabel = 'solicitação de arte';

    protected static ?string $pluralModelLabel = 'solicitações de arte';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ArtRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArtRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArtRequests::route('/'),
            'create' => CreateArtRequest::route('/create'),
            'edit' => EditArtRequest::route('/{record}/edit'),
        ];
    }
}
