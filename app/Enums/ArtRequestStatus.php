<?php

namespace App\Enums;

enum ArtRequestStatus: string
{
    case New = 'new';
    case Quoted = 'quoted';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Converted = 'converted';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Novo',
            self::Quoted => 'Orçado',
            self::Approved => 'Aprovado',
            self::Rejected => 'Recusado',
            self::Converted => 'Convertido em pedido',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::New => 'bg-mark-cyan/20 text-ink',
            self::Quoted => 'bg-mark-cyan/25 text-ink',
            self::Approved => 'bg-emerald-700 text-white',
            self::Rejected => 'bg-red-700 text-white',
            self::Converted => 'bg-ink text-mark-yellow',
        };
    }
}
