<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Support\ProductMedia;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Produto')
                    ->columns(2)
                    ->schema([
                        Select::make('category_id')
                            ->label('Categoria')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('name')->label('Nome')->required()->maxLength(255),
                        TextInput::make('slug')->label('Slug')->maxLength(255)->unique(ignoreRecord: true),
                        TextInput::make('sku')->label('SKU')->maxLength(100)->unique(ignoreRecord: true),
                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'configurable' => 'Personalizável',
                                'simple' => 'Simples',
                            ])
                            ->required()
                            ->default('configurable'),
                        TextInput::make('price_cents')
                            ->label('Preço (centavos)')
                            ->helperText('Ex.: 4990 = R$ 49,90')
                            ->numeric()
                            ->required(),
                        TextInput::make('compare_at_cents')->label('Preço comparado (centavos)')->numeric(),
                        TextInput::make('stock')->label('Estoque')->numeric()->default(0),
                        Toggle::make('track_stock')->label('Controlar estoque')->default(true),
                        Toggle::make('allows_artwork_upload')->label('Aceita upload de arte')->default(true),
                        Toggle::make('allows_custom_text')->label('Aceita texto personalizado')->default(true),
                        Toggle::make('is_active')->label('Ativo')->default(true),
                        Toggle::make('is_featured')->label('Destaque')->default(false),
                        Textarea::make('short_description')->label('Resumo')->rows(2)->columnSpanFull(),
                        Textarea::make('description')->label('Descrição')->rows(5)->columnSpanFull(),
                    ]),
                Section::make('Mídia')
                    ->description('Somente imagem e vídeo. PDF, SVG e executáveis são bloqueados.')
                    ->schema([
                        FileUpload::make('thumbnail_path')
                            ->label('Capa / miniatura')
                            ->helperText('Imagem usada nos cards da loja. Apenas imagem (JPG, PNG, WEBP, GIF), até 5 MB.')
                            ->disk('public')
                            ->directory('products/thumbnails')
                            ->visibility('public')
                            ->acceptedFileTypes(ProductMedia::IMAGE_MIMES)
                            ->rules([
                                'extensions:'.implode(',', ProductMedia::IMAGE_EXTENSIONS),
                            ])
                            ->maxSize(ProductMedia::IMAGE_MAX_KILOBYTES)
                            ->imagePreviewHeight('200')
                            ->preventFilePathTampering()
                            ->columnSpanFull(),
                        Repeater::make('images')
                            ->relationship()
                            ->label('Galeria')
                            ->helperText('Imagens e vídeos do produto (JPG, PNG, WEBP, GIF, MP4, WEBM, MOV). Vídeos até 50 MB.')
                            ->orderColumn('sort_order')
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Arquivo')
                                    ->disk('public')
                                    ->directory('products/gallery')
                                    ->visibility('public')
                                    ->acceptedFileTypes(ProductMedia::allMimes())
                                    ->rules([
                                        'extensions:'.implode(',', ProductMedia::allExtensions()),
                                    ])
                                    ->maxSize(ProductMedia::VIDEO_MAX_KILOBYTES)
                                    ->required()
                                    ->preventFilePathTampering(),
                                TextInput::make('alt')
                                    ->label('Texto alternativo')
                                    ->maxLength(255),
                            ])
                            ->collapsed()
                            ->columnSpanFull(),
                    ]),
                Section::make('Opções de personalização')
                    ->schema([
                        Repeater::make('options')
                            ->relationship()
                            ->label('Opções')
                            ->schema([
                                TextInput::make('name')->label('Nome')->required(),
                                TextInput::make('slug')->label('Slug'),
                                Select::make('type')
                                    ->options([
                                        'select' => 'Lista',
                                        'text' => 'Texto',
                                        'color' => 'Cor',
                                    ])
                                    ->default('select')
                                    ->required(),
                                Toggle::make('is_required')->label('Obrigatória')->default(true),
                                TextInput::make('sort_order')->numeric()->default(0),
                                Repeater::make('values')
                                    ->relationship()
                                    ->label('Valores')
                                    ->schema([
                                        TextInput::make('label')->required(),
                                        TextInput::make('value')->required(),
                                        TextInput::make('price_adjustment_cents')
                                            ->label('Ajuste (centavos)')
                                            ->numeric()
                                            ->default(0),
                                        TextInput::make('sort_order')->numeric()->default(0),
                                    ])
                                    ->columns(2)
                                    ->collapsed(),
                            ])
                            ->collapsed()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
