<?php

declare(strict_types=1);

namespace App\Service;

final class VideoEmbed
{
    public function url(?string $videoUrl): ?string
    {
        $videoUrl = trim((string) $videoUrl);
        if ($videoUrl === '') {
            return null;
        }

        $parts = parse_url($videoUrl);
        if (!is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || !isset($parts['host'])) {
            return null;
        }

        $host = strtolower((string) $parts['host']);
        if (str_starts_with($host, 'www.')) {
            $host = substr($host, 4);
        }

        $path = (string) ($parts['path'] ?? '');
        $id = null;
        $kind = null;

        if (in_array($host, ['youtube.com', 'youtube-nocookie.com', 'm.youtube.com'], true)) {
            $query = [];
            parse_str((string) ($parts['query'] ?? ''), $query);
            if (isset($query['v']) && is_string($query['v'])) {
                $id = $query['v'];
            } elseif (preg_match('#^/(?:embed|shorts|live)/([A-Za-z0-9_-]{6,32})#', $path, $match) === 1) {
                $id = $match[1];
            }
            $kind = 'youtube';
        } elseif ($host === 'youtu.be' && preg_match('#^/([A-Za-z0-9_-]{6,32})#', $path, $match) === 1) {
            $id = $match[1];
            $kind = 'youtube';
        } elseif (in_array($host, ['vimeo.com', 'player.vimeo.com'], true) && preg_match('#/(?:video/)?(\d{6,12})(?:/|$)#', $path, $match) === 1) {
            $id = $match[1];
            $kind = 'vimeo';
        }

        if (!is_string($id) || $kind === null) {
            return null;
        }
        if ($kind === 'youtube' && preg_match('/^[A-Za-z0-9_-]{6,32}$/', $id) !== 1) {
            return null;
        }

        return $kind === 'youtube'
            ? 'https://www.youtube-nocookie.com/embed/'.$id
            : 'https://player.vimeo.com/video/'.$id;
    }

    public function backgroundUrl(?string $videoUrl): ?string
    {
        $embed = $this->url($videoUrl);
        if ($embed === null) {
            return null;
        }

        if (str_contains($embed, 'youtube-nocookie.com')) {
            return $embed.'?autoplay=1&mute=1&controls=0&rel=0&playsinline=1&modestbranding=1';
        }

        return $embed.'?autoplay=1&muted=1&background=1&autopause=0';
    }
}
