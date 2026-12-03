<?php

declare(strict_types=1);

namespace App\Service;

final class SearchHit
{
    public function __construct(
        public string $type,
        public string $title,
        public string $url,
        public string $excerpt,
    ) {
    }
}
