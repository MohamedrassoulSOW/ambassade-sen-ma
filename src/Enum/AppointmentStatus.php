<?php

declare(strict_types=1);

namespace App\Enum;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Complement = 'complement';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Demande reçue',
            self::Confirmed => 'Confirmé',
            self::Complement => 'Complément demandé',
            self::Cancelled => 'Annulé',
            self::Completed => 'Clôturé',
        };
    }

    public function occupiesSlot(): bool
    {
        return match ($this) {
            self::Pending, self::Confirmed, self::Complement => true,
            self::Cancelled, self::Completed => false,
        };
    }
}
