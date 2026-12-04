<?php

declare(strict_types=1);

namespace App\Content;

use App\Entity\SiteSetting;
use App\Repository\SiteSettingRepository;
use App\Repository\UserRepository;
use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\KernelInterface;

final class SiteContentProvisioner
{
    private bool $bootstrapped = false;

    public function __construct(
        private readonly SiteSettingRepository $settings,
        private readonly UserRepository $users,
        private readonly EntityManagerInterface $entityManager,
        private readonly KernelInterface $kernel,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public function ensure(): void
    {
        $this->bootstrapDatabaseIfNeeded();

        $existing = [];
        foreach ($this->settings->findAll() as $setting) {
            $existing[$setting->getSettingKey()] = $setting;
        }

        $created = false;
        foreach (SiteContentCatalog::settings() as [$key, $label, $value]) {
            if (isset($existing[$key])) {
                if ($existing[$key]->getLabel() !== $label) {
                    $existing[$key]->setLabel($label);
                    $created = true;
                }
                continue;
            }
            $setting = new SiteSetting();
            $setting->setSettingKey($key);
            $setting->setLabel($label);
            $setting->setValue($value);
            $this->entityManager->persist($setting);
            $created = true;
        }

        foreach ($existing as $key => $setting) {
            if (str_starts_with($key, 'consulate_') || $key === 'demo_banner') {
                $this->entityManager->remove($setting);
                $created = true;
            }
        }

        if ($created) {
            $this->entityManager->flush();
        }
    }

    private function bootstrapDatabaseIfNeeded(): void
    {
        if ($this->bootstrapped) {
            return;
        }
        $this->bootstrapped = true;

        $this->ensureStorageDirectories();

        if (!$this->tableExists('site_setting')) {
            // Les anciennes migrations sont en SQL SQLite : on crée le schéma
            // depuis les entités pour MySQL (local WAMP / hébergement) et SQLite.
            $this->runConsole([
                'command' => 'doctrine:schema:update',
                '--force' => true,
                '--complete' => true,
                '--no-interaction' => true,
            ]);
            $this->entityManager->clear();
        }

        if (!$this->tableExists('site_setting')) {
            throw new \RuntimeException('La base de données n’a pas pu être initialisée. Vérifiez que le dossier var/ est accessible en écriture.');
        }

        if ($this->users->count([]) === 0) {
            $this->runConsole([
                'command' => 'doctrine:fixtures:load',
                '--no-interaction' => true,
                '--group' => 'base',
            ]);
            $this->entityManager->clear();
        }
    }

    private function tableExists(string $table): bool
    {
        try {
            $this->entityManager->getConnection()->executeQuery(sprintf('SELECT 1 FROM %s LIMIT 1', $table));

            return true;
        } catch (TableNotFoundException) {
            return false;
        } catch (\Throwable $exception) {
            $message = strtolower($exception->getMessage());
            if (str_contains($message, 'no such table') || str_contains($message, 'table introuvable') || str_contains($message, 'doesn\'t exist') || str_contains($message, 'base table or view not found')) {
                return false;
            }

            throw $exception;
        }
    }

    /** @param array<string, scalar|null> $input */
    private function runConsole(array $input): void
    {
        $application = new Application($this->kernel);
        $application->setAutoExit(false);
        $code = $application->run(new ArrayInput($input), new NullOutput());
        if ($code !== 0) {
            throw new \RuntimeException(sprintf('La commande %s a échoué.', (string) ($input['command'] ?? 'console')));
        }
    }

    private function ensureStorageDirectories(): void
    {
        foreach (['var', 'var/cache', 'var/log', 'var/uploads'] as $relative) {
            $directory = $this->projectDir.'/'.$relative;
            if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
                throw new \RuntimeException(sprintf('Impossible de créer le dossier %s.', $relative));
            }
        }
    }
}
