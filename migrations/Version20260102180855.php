<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260102180855 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE lab_enrollment (id INT AUTO_INCREMENT NOT NULL, lab_id INT NOT NULL, student_id INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_B38F00FA628913D5 (lab_id), INDEX IDX_B38F00FACB944F1A (student_id), UNIQUE INDEX uniq_lab_student (lab_id, student_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE lab_enrollment ADD CONSTRAINT FK_B38F00FA628913D5 FOREIGN KEY (lab_id) REFERENCES lab (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE lab_enrollment ADD CONSTRAINT FK_B38F00FACB944F1A FOREIGN KEY (student_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE lab ADD teacher_id INT DEFAULT NULL, ADD scheduled_at DATETIME DEFAULT NULL, ADD meeting_link VARCHAR(255) DEFAULT NULL, ADD max_seats INT DEFAULT NULL');
        $this->addSql('ALTER TABLE lab ADD CONSTRAINT FK_61D6B1C441807E1D FOREIGN KEY (teacher_id) REFERENCES `user` (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_61D6B1C441807E1D ON lab (teacher_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE lab_enrollment DROP FOREIGN KEY FK_B38F00FA628913D5');
        $this->addSql('ALTER TABLE lab_enrollment DROP FOREIGN KEY FK_B38F00FACB944F1A');
        $this->addSql('DROP TABLE lab_enrollment');
        $this->addSql('ALTER TABLE lab DROP FOREIGN KEY FK_61D6B1C441807E1D');
        $this->addSql('DROP INDEX IDX_61D6B1C441807E1D ON lab');
        $this->addSql('ALTER TABLE lab DROP teacher_id, DROP scheduled_at, DROP meeting_link, DROP max_seats');
    }
}
