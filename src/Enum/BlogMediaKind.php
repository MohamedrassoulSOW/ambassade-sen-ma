<?php

declare(strict_types=1);

namespace App\Enum;

enum BlogMediaKind: string
{
    case Photo = 'photo';
    case Video = 'video';

    public function label(): string
    {
        return match ($this) {
            self::Photo => 'Image',
            self::Video => 'Vidéo',
        };
    }
}
