<?php

namespace App\Enums;

enum QuoteStatus: string
{
    case Draft = 'draft';
    case Converted = 'converted';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Rascunho',
            self::Converted => 'Convertido em pedido',
            self::Cancelled => 'Cancelado',
        };
    }
}
