<?php

declare(strict_types=1);

namespace App\Enum;

enum AnnouncementLevel: string
{
    case Info = 'info';
    case Urgent = 'urgent';

    public function label(): string
    {
        return match ($this) {
            self::Info => 'Information',
            self::Urgent => 'Urgent',
        };
    }
}
