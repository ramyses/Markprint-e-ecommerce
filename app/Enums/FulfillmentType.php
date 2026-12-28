<?php

namespace App\Enums;

enum FulfillmentType: string
{
    case Shipping = 'shipping';
    case Pickup = 'pickup';

    public function label(): string
    {
        return match ($this) {
            self::Shipping => 'Entrega',
            self::Pickup => 'Retirada na loja',
        };
    }
}
