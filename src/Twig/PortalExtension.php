<?php

declare(strict_types=1);

namespace App\Twig;

use App\Entity\TimeSlot;
use App\Repository\AnnouncementRepository;
use App\Service\FrenchDate;
use App\Service\SiteSettings;
use App\Service\VideoEmbed;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

final class PortalExtension extends AbstractExtension
{
    public function __construct(
        private readonly SiteSettings $settings,
        private readonly FrenchDate $dates,
        private readonly AnnouncementRepository $announcements,
        private readonly VideoEmbed $videos,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('site_setting', $this->setting(...)),
            new TwigFunction('french_date', $this->dates->full(...)),
            new TwigFunction('french_slot', $this->dates->slot(...)),
            new TwigFunction('urgent_announcements', $this->urgent(...)),
            new TwigFunction('video_embed', $this->videos->url(...)),
            new TwigFunction('video_background', $this->videos->backgroundUrl(...)),
        ];
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('lines', $this->lines(...)),
            new TwigFilter('excerpt', $this->excerpt(...)),
        ];
    }

    public function setting(string $key, string $default = ''): string
    {
        return $this->settings->get($key, $default);
    }

    /** @return list<string> */
    public function lines(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        $rows = preg_split('/\R/u', $text) ?: [];

        return array_values(array_filter(array_map(trim(...), $rows), static fn (string $line): bool => $line !== ''));
    }

    public function excerpt(string $text, int $length = 180): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $length - 1)).'…';
    }

    /** @return list<\App\Entity\Announcement> */
    public function urgent(): array
    {
        try {
            return array_values(array_filter(
                $this->announcements->findVisible(new \DateTimeImmutable()),
                static fn ($announcement): bool => $announcement->getLevel()->value === 'urgent',
            ));
        } catch (\Throwable) {
            return [];
        }
    }
}
