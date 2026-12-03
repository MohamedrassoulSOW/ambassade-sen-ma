<?php

declare(strict_types=1);

namespace App\Enum;

enum MediaKind: string
{
    case Photo = 'photo';
    case Document = 'document';
    case Video = 'video';

    public function label(): string
    {
        return match ($this) {
            self::Photo => 'Photo',
            self::Document => 'Document',
            self::Video => 'Vidéo',
        };
    }
}
