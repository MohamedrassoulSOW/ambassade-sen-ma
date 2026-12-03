<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261202201000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Classe chaque pièce d’authentification : diplôme, passeport ou carte consulaire.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE diploma_document ADD COLUMN kind VARCHAR(30) NOT NULL DEFAULT 'diplome'");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE diploma_document DROP COLUMN kind');
    }
}
