<?php

declare(strict_types=1);

namespace App\Service;

final class FormGuard
{
    public function isSpam(string $honeypot, int $startedAt): bool
    {
        if (trim($honeypot) !== '') {
            return true;
        }

        return (time() - $startedAt) < 3;
    }

    public function isExpired(int $startedAt): bool
    {
        $elapsed = time() - $startedAt;

        return $startedAt <= 0 || $elapsed < 0 || $elapsed > 7200;
    }
}
