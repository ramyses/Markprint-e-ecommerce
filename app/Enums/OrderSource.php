<?php

namespace App\Enums;

enum OrderSource: string
{
    case Online = 'online';
    case Pdv = 'pdv';

    public function label(): string
    {
        return match ($this) {
            self::Online => 'Loja online',
            self::Pdv => 'PDV',
        };
    }
}
