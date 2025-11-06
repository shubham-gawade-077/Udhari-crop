<?php

namespace App\Enums;

enum CustomerCategory: string
{
    case RETAILER = 'retailer';
    case WHOLESALER = 'wholesaler';
    case REGULAR = 'regular';
    case CREDIT = 'credit';
    case VIP = 'vip';
    case DISTRIBUTOR = 'distributor';

    public function label(): string
    {
        return match($this) {
            self::RETAILER => 'Retailer',
            self::WHOLESALER => 'Wholesaler',
            self::REGULAR => 'Regular',
            self::CREDIT => 'Credit',
            self::VIP => 'VIP',
            self::DISTRIBUTOR => 'Distributor',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }
}
