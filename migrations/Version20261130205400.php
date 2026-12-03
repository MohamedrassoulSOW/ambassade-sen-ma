<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261130205400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les diapositives photo ou vidéo du diaporama d’accueil.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE home_slide (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(180) NOT NULL, kind VARCHAR(20) NOT NULL, alt_text VARCHAR(255) NOT NULL, file_name VARCHAR(255) DEFAULT NULL, video_url VARCHAR(500) DEFAULT NULL, position INTEGER NOT NULL, published BOOLEAN NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE home_slide');
    }
}
