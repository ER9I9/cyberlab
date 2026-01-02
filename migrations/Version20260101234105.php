<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260101234105 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user CHANGE full_name full_name VARCHAR(120) NOT NULL, CHANGE enabled is_active TINYINT(1) DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE user RENAME INDEX uniq_8d93d649e7927c74 TO uniq_user_email');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `user` CHANGE full_name full_name VARCHAR(255) NOT NULL, CHANGE is_active enabled TINYINT(1) DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE `user` RENAME INDEX uniq_user_email TO UNIQ_8D93D649E7927C74');
    }
}
