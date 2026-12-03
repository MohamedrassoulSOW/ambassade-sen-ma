<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261202195400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les demandes d’authentification de diplômes.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE diploma_request (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, reference VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, level VARCHAR(20) NOT NULL, last_name VARCHAR(80) NOT NULL, first_name VARCHAR(80) NOT NULL, email VARCHAR(180) NOT NULL, phone VARCHAR(30) NOT NULL, birth_date DATE NOT NULL, passport_number VARCHAR(20) NOT NULL, city VARCHAR(120) NOT NULL, diploma_title VARCHAR(180) NOT NULL, institution VARCHAR(180) NOT NULL, awarded_year INTEGER NOT NULL, country VARCHAR(80) NOT NULL, message CLOB NOT NULL, internal_note CLOB DEFAULT NULL, consent_at DATETIME NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX uniq_diploma_reference ON diploma_request (reference)');
        $this->addSql('CREATE TABLE diploma_document (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, request_id INTEGER NOT NULL, stored_name VARCHAR(80) NOT NULL, original_name VARCHAR(180) NOT NULL, mime_type VARCHAR(80) NOT NULL, CONSTRAINT FK_DIPLOMA_DOCUMENT_REQUEST FOREIGN KEY (request_id) REFERENCES diploma_request (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_diploma_stored_name ON diploma_document (stored_name)');
        $this->addSql('CREATE INDEX IDX_DIPLOMA_DOCUMENT_REQUEST ON diploma_document (request_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE diploma_document');
        $this->addSql('DROP TABLE diploma_request');
    }
}
