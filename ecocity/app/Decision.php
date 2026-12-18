<?php

namespace App;

enum Decision: string
{
    case pending = 'pending';
    case yes = 'yes';
    case no = 'no';
    case voided = 'voided';
    case withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::pending => 'На рассмотрении',
            self::yes => 'Одобрена',
            self::no => 'Отклонена',
            self::voided => 'Аннулирована',
            self::withdrawn => 'Отозвана',
        };
    }

    public function next(): array
    {
        return match ($this) {
            self::pending => ['yes', 'no', 'voided', 'withdrawn'],
            default => []
        };
    }
}
