<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261130201743 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les billets de blog et leurs images ou vidéos.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE blog_post (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(180) NOT NULL, slug VARCHAR(180) NOT NULL, locale VARCHAR(8) NOT NULL, excerpt CLOB NOT NULL, content CLOB NOT NULL, author_name VARCHAR(120) NOT NULL, cover_file_name VARCHAR(255) DEFAULT NULL, cover_alt VARCHAR(255) NOT NULL, status VARCHAR(20) NOT NULL, published_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX blog_slug_locale ON blog_post (slug, locale)');
        $this->addSql('CREATE TABLE blog_media (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, kind VARCHAR(20) NOT NULL, alt_text VARCHAR(255) NOT NULL, caption CLOB DEFAULT NULL, file_name VARCHAR(255) DEFAULT NULL, video_url VARCHAR(500) DEFAULT NULL, position INTEGER NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, post_id INTEGER NOT NULL, CONSTRAINT FK_9AC3E2C44B89032C FOREIGN KEY (post_id) REFERENCES blog_post (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_9AC3E2C44B89032C ON blog_media (post_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE blog_media');
        $this->addSql('DROP TABLE blog_post');
    }
}
