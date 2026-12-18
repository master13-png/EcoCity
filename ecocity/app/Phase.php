<?php

namespace App;

enum Phase: string
{
    case draft = 'draft';
    case open = 'open';
    case closed = 'closed';
    case done = 'done';
    case cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::draft => 'Черновик',
            self::open => 'Регистрация открыта',
            self::closed => 'Регистрация закрыта',
            self::done => 'Завершено',
            self::cancelled => 'Отменено',
        };
    }

    public function next(): array
    {
        return match ($this) {
            self::draft => ['open', 'cancelled'],
            self::open => ['draft', 'closed', 'cancelled'],
            self::closed => ['open', 'done', 'cancelled'],
            default => []
        };
    }
}
