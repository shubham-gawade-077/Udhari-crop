<?php

namespace App\Enums;

enum CustomerType: string
{
    case INDIVIDUAL = 'individual';
    case BUSINESS = 'business';

    public function label(): string
    {
        return match($this) {
            self::INDIVIDUAL   => 'Individual',
            self::BUSINESS      => 'Business',
        };
    }

    /**
     * Get all options as [value => label] (for forms)
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }
        return $options;
    }
}
