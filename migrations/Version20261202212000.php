<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261202212000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Classe chaque pièce de dérogation : passeport, inscription, bail ou prise en charge.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE derogation_document ADD COLUMN kind VARCHAR(30) NOT NULL DEFAULT 'passeport_identite'");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE derogation_document DROP COLUMN kind');
    }
}
