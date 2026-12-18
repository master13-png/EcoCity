<?php

namespace App;

enum Booking: string
{
    case yes = 'yes';
    case wait = 'wait';
    case cancelled = 'cancelled';
    case expired = 'expired';
    case removed = 'removed';
    case left = 'left';

    public function label(): string
    {
        return match ($this) {
            self::yes => 'Подтверждена',
            self::wait => 'В листе ожидания',
            self::cancelled => 'Отменена в связи с отменой мероприятия',
            self::expired => 'Не подтверждена (лист ожидания истёк)',
            self::removed => 'Исключена администратором',
            self::left => 'Отменена командой',
        };
    }

    public function next(): array
    {
        return match ($this) {
            self::yes => ['left', 'removed', 'cancelled'],
            self::wait => ['yes', 'expired', 'removed', 'cancelled', 'left'],
            default => []
        };
    }
}
