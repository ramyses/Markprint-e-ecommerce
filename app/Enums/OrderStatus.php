<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingReview = 'pending_review';
    case InProduction = 'in_production';
    case Ready = 'ready';
    case Shipped = 'shipped';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PendingReview => 'Aguardando revisão',
            self::InProduction => 'Em produção',
            self::Ready => 'Pronto',
            self::Shipped => 'Enviado',
            self::Cancelled => 'Cancelado',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PendingReview => 'bg-amber-600 text-white',
            self::InProduction => 'bg-mark-cyan/20 text-ink',
            self::Ready => 'bg-emerald-700 text-white',
            self::Shipped => 'bg-ink text-mark-yellow',
            self::Cancelled => 'bg-red-700 text-white',
        };
    }

    /** @return list<self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PendingReview => [self::InProduction, self::Cancelled],
            self::InProduction => [self::Ready, self::Cancelled],
            self::Ready => [self::Shipped, self::Cancelled],
            self::Shipped => [],
            self::Cancelled => [],
        };
    }
}
