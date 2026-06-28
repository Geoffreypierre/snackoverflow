<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260627180504 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE avis (id INT AUTO_INCREMENT NOT NULL, note INT DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, date DATETIME DEFAULT NULL, user_id INT DEFAULT NULL, menu_id INT DEFAULT NULL, snack_id INT DEFAULT NULL, INDEX IDX_8F91ABF0A76ED395 (user_id), INDEX IDX_8F91ABF0CCD7E912 (menu_id), INDEX IDX_8F91ABF0F469C3E0 (snack_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE menu (id INT AUTO_INCREMENT NOT NULL, entree VARCHAR(255) DEFAULT NULL, plat VARCHAR(255) DEFAULT NULL, accompagnement VARCHAR(255) DEFAULT NULL, boisson VARCHAR(255) DEFAULT NULL, dessert VARCHAR(255) DEFAULT NULL, prix DOUBLE PRECISION DEFAULT NULL, nom VARCHAR(255) DEFAULT NULL, snack_id INT DEFAULT NULL, INDEX IDX_7D053A93F469C3E0 (snack_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE snack (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE avis ADD CONSTRAINT FK_8F91ABF0A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE avis ADD CONSTRAINT FK_8F91ABF0CCD7E912 FOREIGN KEY (menu_id) REFERENCES menu (id)');
        $this->addSql('ALTER TABLE avis ADD CONSTRAINT FK_8F91ABF0F469C3E0 FOREIGN KEY (snack_id) REFERENCES snack (id)');
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT FK_7D053A93F469C3E0 FOREIGN KEY (snack_id) REFERENCES snack (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE avis DROP FOREIGN KEY FK_8F91ABF0A76ED395');
        $this->addSql('ALTER TABLE avis DROP FOREIGN KEY FK_8F91ABF0CCD7E912');
        $this->addSql('ALTER TABLE avis DROP FOREIGN KEY FK_8F91ABF0F469C3E0');
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY FK_7D053A93F469C3E0');
        $this->addSql('DROP TABLE avis');
        $this->addSql('DROP TABLE menu');
        $this->addSql('DROP TABLE snack');
        $this->addSql('DROP TABLE user');
    }
}
