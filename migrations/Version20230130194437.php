<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230130194437 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contact_address (id INT AUTO_INCREMENT NOT NULL, contact_details_id INT NOT NULL, street VARCHAR(255) DEFAULT NULL, number VARCHAR(20) DEFAULT NULL, zip VARCHAR(10) DEFAULT NULL, city VARCHAR(255) DEFAULT NULL, country VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_97614E007CA35EB5 (contact_details_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contact_phone (id INT AUTO_INCREMENT NOT NULL, contact_details_id INT NOT NULL, type VARCHAR(255) NOT NULL, number VARCHAR(30) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_696587D27CA35EB5 (contact_details_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contact_address ADD CONSTRAINT FK_97614E007CA35EB5 FOREIGN KEY (contact_details_id) REFERENCES contact_details (id)');
        $this->addSql('ALTER TABLE contact_phone ADD CONSTRAINT FK_696587D27CA35EB5 FOREIGN KEY (contact_details_id) REFERENCES contact_details (id)');
        $this->addSql('ALTER TABLE contact_details DROP address_street, DROP address_number, DROP address_zip, DROP address_city, DROP address_country, DROP phone_mobile');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contact_address DROP FOREIGN KEY FK_97614E007CA35EB5');
        $this->addSql('ALTER TABLE contact_phone DROP FOREIGN KEY FK_696587D27CA35EB5');
        $this->addSql('DROP TABLE contact_address');
        $this->addSql('DROP TABLE contact_phone');
        $this->addSql('ALTER TABLE contact_details ADD address_street VARCHAR(255) DEFAULT NULL, ADD address_number VARCHAR(20) DEFAULT NULL, ADD address_zip VARCHAR(10) DEFAULT NULL, ADD address_city VARCHAR(255) DEFAULT NULL, ADD address_country VARCHAR(255) NOT NULL, ADD phone_mobile VARCHAR(30) DEFAULT NULL');
    }
}
