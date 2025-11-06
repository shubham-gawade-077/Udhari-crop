<?php

namespace App\Enums;

enum BusinessType: string
{
    case PROPRIETORSHIP = 'proprietorship';
    case PARTNERSHIP   = 'partnership';
    case PVT_LTD       = 'pvt ltd';
    case LLP           = 'llp';
    case PUBLIC_LTD    = 'public ltd';

    public function label(): string
    {
        return match($this) {
            self::PROPRIETORSHIP => 'Proprietorship',
            self::PARTNERSHIP    => 'Partnership',
            self::PVT_LTD        => 'Private Limited',
            self::LLP            => 'LLP',
            self::PUBLIC_LTD     => 'Public Limited',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->label()])
            ->toArray();
    }
}
