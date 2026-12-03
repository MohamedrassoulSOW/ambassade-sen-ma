<?php

declare(strict_types=1);

namespace App\Service;

use App\Content\SiteContentCatalog;
use App\Content\SiteContentProvisioner;
use App\Repository\SiteSettingRepository;

final class SiteSettings
{
    /** @var array<string, string>|null */
    private ?array $values = null;

    public function __construct(
        private readonly SiteSettingRepository $settings,
        private readonly SiteContentProvisioner $provisioner,
    ) {
    }

    public function get(string $key, string $default = ''): string
    {
        return $this->all()[$key] ?? $default;
    }

    /** @return array<string, string> */
    public function all(): array
    {
        if ($this->values !== null) {
            return $this->values;
        }

        try {
            $values = $this->load();
            foreach (SiteContentCatalog::settings() as [$key]) {
                if (!isset($values[$key])) {
                    $this->provisioner->ensure();
                    $values = $this->load();
                    break;
                }
            }
            $this->values = $values;
        } catch (\Throwable) {
            $this->values = [];
        }

        return $this->values;
    }

    /** @return array<string, string> */
    private function load(): array
    {
        $values = [];
        foreach ($this->settings->findAll() as $setting) {
            $values[$setting->getSettingKey()] = $setting->getValue();
        }

        return $values;
    }
}
