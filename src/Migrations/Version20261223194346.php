<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261223194346 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_chien (user_id INT NOT NULL, chien_id INT NOT NULL, PRIMARY KEY (user_id, chien_id))');
        $this->addSql('CREATE INDEX IDX_F166FD26A76ED395 ON user_chien (user_id)');
        $this->addSql('CREATE INDEX IDX_F166FD26BFCF400E ON user_chien (chien_id)');
        $this->addSql('ALTER TABLE user_chien ADD CONSTRAINT FK_F166FD26A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_chien ADD CONSTRAINT FK_F166FD26BFCF400E FOREIGN KEY (chien_id) REFERENCES chien (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user_chien DROP CONSTRAINT FK_F166FD26A76ED395');
        $this->addSql('ALTER TABLE user_chien DROP CONSTRAINT FK_F166FD26BFCF400E');
        $this->addSql('DROP TABLE user_chien');
    }
}
