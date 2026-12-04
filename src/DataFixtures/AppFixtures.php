<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Content\SiteContentCatalog;
use App\Entity\SiteSetting;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture implements FixtureGroupInterface
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public static function getGroups(): array
    {
        return ['base'];
    }

    public function load(ObjectManager $manager): void
    {
        $this->loadUsers($manager);
        $this->loadSettings($manager);
        $manager->flush();
    }

    private function loadUsers(ObjectManager $manager): void
    {
        $accounts = [
            ['Awa', 'Ndiaye', 'admin@ambassade.local', 'Changez-Moi-Admin-2026', ['ROLE_ADMIN']],
            ['Moussa', 'Sarr', 'editeur@ambassade.local', 'Changez-Moi-Editeur-2026', ['ROLE_EDITOR']],
            ['Fatou', 'Diallo', 'agent@ambassade.local', 'Changez-Moi-Agent-2026', ['ROLE_AGENT']],
        ];

        foreach ($accounts as [$firstName, $lastName, $email, $password, $roles]) {
            $user = new User();
            $user->setFirstName($firstName);
            $user->setLastName($lastName);
            $user->setEmail($email);
            $user->setRoles($roles);
            $user->setPassword($this->passwordHasher->hashPassword($user, $password));
            $manager->persist($user);
        }
    }

    private function loadSettings(ObjectManager $manager): void
    {
        foreach (SiteContentCatalog::settings() as [$key, $label, $value]) {
            $setting = new SiteSetting();
            $setting->setSettingKey($key);
            $setting->setLabel($label);
            $setting->setValue($value);
            $manager->persist($setting);
        }
    }
}
