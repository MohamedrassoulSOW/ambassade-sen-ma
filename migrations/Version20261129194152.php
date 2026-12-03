<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261129194152 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE announcement (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                title VARCHAR(180) NOT NULL,
                body CLOB NOT NULL,
                level VARCHAR(20) NOT NULL,
                active BOOLEAN NOT NULL,
                starts_at DATETIME NOT NULL,
                ends_at DATETIME NOT NULL,
                link_label VARCHAR(180) DEFAULT NULL,
                link_url VARCHAR(255) DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE appointment (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                reference VARCHAR(32) NOT NULL,
                first_name VARCHAR(80) NOT NULL,
                last_name VARCHAR(80) NOT NULL,
                email VARCHAR(180) NOT NULL,
                phone VARCHAR(30) NOT NULL,
                complement CLOB DEFAULT NULL,
                privacy_accepted BOOLEAN NOT NULL,
                status VARCHAR(20) NOT NULL,
                admin_note CLOB DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                reason_id INTEGER NOT NULL,
                slot_id INTEGER NOT NULL,
                CONSTRAINT FK_FE38F84459BB1592 FOREIGN KEY (reason_id) REFERENCES appointment_reason (id) NOT DEFERRABLE INITIALLY IMMEDIATE,
                CONSTRAINT FK_FE38F84459E5119C FOREIGN KEY (slot_id) REFERENCES time_slot (id) NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX appointment_reference ON appointment (reference)');
        $this->addSql('CREATE INDEX IDX_FE38F84459BB1592 ON appointment (reason_id)');
        $this->addSql('CREATE INDEX IDX_FE38F84459E5119C ON appointment (slot_id)');
        $this->addSql(<<<'SQL'
            CREATE TABLE appointment_reason (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                name VARCHAR(140) NOT NULL,
                slug VARCHAR(160) NOT NULL,
                locale VARCHAR(8) NOT NULL,
                description CLOB NOT NULL,
                duration_minutes INTEGER NOT NULL,
                instructions CLOB NOT NULL,
                documents_to_bring CLOB NOT NULL,
                active BOOLEAN NOT NULL,
                position INTEGER NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX reason_slug_locale ON appointment_reason (slug, locale)');
        $this->addSql(<<<'SQL'
            CREATE TABLE audit_log (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                occurred_at DATETIME NOT NULL,
                actor VARCHAR(180) NOT NULL,
                "action" VARCHAR(80) NOT NULL,
                subject VARCHAR(180) NOT NULL,
                details VARCHAR(255) NOT NULL
            )
        SQL);
        $this->addSql('CREATE INDEX audit_occurred_at ON audit_log (occurred_at)');
        $this->addSql(<<<'SQL'
            CREATE TABLE consular_procedure (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                title VARCHAR(180) NOT NULL,
                slug VARCHAR(180) NOT NULL,
                locale VARCHAR(8) NOT NULL,
                category VARCHAR(32) NOT NULL,
                purpose CLOB NOT NULL,
                audience CLOB NOT NULL,
                conditions CLOB NOT NULL,
                required_documents CLOB NOT NULL,
                steps CLOB NOT NULL,
                submission_mode CLOB NOT NULL,
                fees_label VARCHAR(180) DEFAULT NULL,
                fees_confirmed BOOLEAN NOT NULL,
                delay_label VARCHAR(180) DEFAULT NULL,
                delay_confirmed BOOLEAN NOT NULL,
                contact_service VARCHAR(180) NOT NULL,
                position INTEGER NOT NULL,
                status VARCHAR(20) NOT NULL,
                published_at DATETIME DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX procedure_slug_locale ON consular_procedure (slug, locale)');
        $this->addSql(<<<'SQL'
            CREATE TABLE contact_message (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                name VARCHAR(120) NOT NULL,
                email VARCHAR(180) NOT NULL,
                subject VARCHAR(120) NOT NULL,
                message CLOB NOT NULL,
                created_at DATETIME NOT NULL,
                handled BOOLEAN NOT NULL
            )
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE faq_item (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                locale VARCHAR(8) NOT NULL,
                theme VARCHAR(80) NOT NULL,
                question VARCHAR(255) NOT NULL,
                answer CLOB NOT NULL,
                position INTEGER NOT NULL,
                published BOOLEAN NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE media_item (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                title VARCHAR(180) NOT NULL,
                kind VARCHAR(20) NOT NULL,
                alt_text VARCHAR(255) NOT NULL,
                caption CLOB DEFAULT NULL,
                file_name VARCHAR(255) DEFAULT NULL,
                video_url VARCHAR(255) DEFAULT NULL,
                published BOOLEAN NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE news_article (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                title VARCHAR(180) NOT NULL,
                slug VARCHAR(180) NOT NULL,
                locale VARCHAR(8) NOT NULL,
                category VARCHAR(32) NOT NULL,
                excerpt CLOB NOT NULL,
                content CLOB NOT NULL,
                author_name VARCHAR(120) NOT NULL,
                highlighted BOOLEAN NOT NULL,
                status VARCHAR(20) NOT NULL,
                published_at DATETIME DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX news_slug_locale ON news_article (slug, locale)');
        $this->addSql(<<<'SQL'
            CREATE TABLE page (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                title VARCHAR(180) NOT NULL,
                slug VARCHAR(180) NOT NULL,
                locale VARCHAR(8) NOT NULL,
                section VARCHAR(32) NOT NULL,
                excerpt CLOB NOT NULL,
                content CLOB NOT NULL,
                meta_description VARCHAR(180) NOT NULL,
                position INTEGER NOT NULL,
                status VARCHAR(20) NOT NULL,
                published_at DATETIME DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX page_slug_locale ON page (slug, locale)');
        $this->addSql(<<<'SQL'
            CREATE TABLE site_setting (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                setting_key VARCHAR(80) NOT NULL,
                label VARCHAR(140) NOT NULL,
                value CLOB NOT NULL
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX UNIQ_64D05A535FA1E697 ON site_setting (setting_key)');
        $this->addSql(<<<'SQL'
            CREATE TABLE time_slot (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                starts_at DATETIME NOT NULL,
                ends_at DATETIME NOT NULL,
                capacity INTEGER NOT NULL,
                blocked BOOLEAN NOT NULL,
                block_reason VARCHAR(180) DEFAULT NULL,
                reason_id INTEGER DEFAULT NULL,
                CONSTRAINT FK_1B3294A59BB1592 FOREIGN KEY (reason_id) REFERENCES appointment_reason (id) ON DELETE
                SET
                    NULL NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql('CREATE INDEX slot_starts_at ON time_slot (starts_at)');
        $this->addSql('CREATE INDEX IDX_1B3294A59BB1592 ON time_slot (reason_id)');
        $this->addSql(<<<'SQL'
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                email VARCHAR(180) NOT NULL,
                first_name VARCHAR(80) NOT NULL,
                last_name VARCHAR(80) NOT NULL,
                password VARCHAR(255) NOT NULL,
                roles CLOB NOT NULL,
                active BOOLEAN NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )
        SQL);
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON users (email)');
        $this->addSql(<<<'SQL'
            CREATE TABLE messenger_messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                body CLOB NOT NULL,
                headers CLOB NOT NULL,
                queue_name VARCHAR(190) NOT NULL,
                created_at DATETIME NOT NULL,
                available_at DATETIME NOT NULL,
                delivered_at DATETIME DEFAULT NULL
            )
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (
                queue_name, available_at, delivered_at,
                id
            )
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE announcement');
        $this->addSql('DROP TABLE appointment');
        $this->addSql('DROP TABLE appointment_reason');
        $this->addSql('DROP TABLE audit_log');
        $this->addSql('DROP TABLE consular_procedure');
        $this->addSql('DROP TABLE contact_message');
        $this->addSql('DROP TABLE faq_item');
        $this->addSql('DROP TABLE media_item');
        $this->addSql('DROP TABLE news_article');
        $this->addSql('DROP TABLE page');
        $this->addSql('DROP TABLE site_setting');
        $this->addSql('DROP TABLE time_slot');
        $this->addSql('DROP TABLE users');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
