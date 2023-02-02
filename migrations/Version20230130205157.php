<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230130205157 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE artist DROP FOREIGN KEY FK_1599687E7A1254A');
        $this->addSql('ALTER TABLE contact_address DROP FOREIGN KEY FK_97614E007CA35EB5');
        $this->addSql('ALTER TABLE contact_phone DROP FOREIGN KEY FK_696587D27CA35EB5');
        $this->addSql('DROP TABLE contact_address');
        $this->addSql('DROP TABLE contact_phone');
        $this->addSql('DROP TABLE contact_details');
        $this->addSql('DROP INDEX UNIQ_1599687E7A1254A ON artist');
        $this->addSql('ALTER TABLE artist ADD contact_address_street VARCHAR(255) DEFAULT NULL, ADD contact_address_number VARCHAR(20) DEFAULT NULL, ADD contact_address_zip VARCHAR(10) DEFAULT NULL, ADD contact_address_city VARCHAR(255) DEFAULT NULL, ADD contact_address_country VARCHAR(255) NOT NULL, ADD contact_phone_home VARCHAR(30) DEFAULT NULL, ADD contact_phone_mobile VARCHAR(30) DEFAULT NULL, ADD mail VARCHAR(255) NOT NULL, DROP contact_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contact_address (id INT AUTO_INCREMENT NOT NULL, contact_details_id INT NOT NULL, street VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, number VARCHAR(20) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, zip VARCHAR(10) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, city VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, country VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_97614E007CA35EB5 (contact_details_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE contact_phone (id INT AUTO_INCREMENT NOT NULL, contact_details_id INT NOT NULL, type VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, number VARCHAR(30) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_696587D27CA35EB5 (contact_details_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE contact_details (id INT AUTO_INCREMENT NOT NULL, phone_home VARCHAR(30) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, mail VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE contact_address ADD CONSTRAINT FK_97614E007CA35EB5 FOREIGN KEY (contact_details_id) REFERENCES contact_details (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE contact_phone ADD CONSTRAINT FK_696587D27CA35EB5 FOREIGN KEY (contact_details_id) REFERENCES contact_details (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE artist ADD contact_id INT DEFAULT NULL, DROP contact_address_street, DROP contact_address_number, DROP contact_address_zip, DROP contact_address_city, DROP contact_address_country, DROP contact_phone_home, DROP contact_phone_mobile, DROP mail');
        $this->addSql('ALTER TABLE artist ADD CONSTRAINT FK_1599687E7A1254A FOREIGN KEY (contact_id) REFERENCES contact_details (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1599687E7A1254A ON artist (contact_id)');
    }
}
