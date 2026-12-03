<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261202183000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les demandes de dérogation pour le titre de séjour étudiant.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE derogation_request (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, reference VARCHAR(20) NOT NULL, kind VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, last_name VARCHAR(80) NOT NULL, first_name VARCHAR(80) NOT NULL, email VARCHAR(180) NOT NULL, phone VARCHAR(30) NOT NULL, birth_date DATE NOT NULL, passport_number VARCHAR(20) NOT NULL, city VARCHAR(120) NOT NULL, institution VARCHAR(180) NOT NULL, program VARCHAR(180) NOT NULL, message CLOB NOT NULL, internal_note CLOB DEFAULT NULL, consent_at DATETIME NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX uniq_derogation_reference ON derogation_request (reference)');
        $this->addSql('CREATE TABLE derogation_document (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, request_id INTEGER NOT NULL, stored_name VARCHAR(80) NOT NULL, original_name VARCHAR(180) NOT NULL, mime_type VARCHAR(80) NOT NULL, CONSTRAINT FK_DEROGATION_DOCUMENT_REQUEST FOREIGN KEY (request_id) REFERENCES derogation_request (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_derogation_stored_name ON derogation_document (stored_name)');
        $this->addSql('CREATE INDEX IDX_DEROGATION_DOCUMENT_REQUEST ON derogation_document (request_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE derogation_document');
        $this->addSql('DROP TABLE derogation_request');
    }
}
