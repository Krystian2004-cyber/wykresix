<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261213175412 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Delete variables and observations with their owner';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__observation AS SELECT id, value, date, variable_id FROM observation');
        $this->addSql('DROP TABLE observation');
        $this->addSql('CREATE TABLE observation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, value DOUBLE PRECISION NOT NULL, date DATE NOT NULL, variable_id INTEGER NOT NULL, CONSTRAINT FK_C576DBE0F3037E8E FOREIGN KEY (variable_id) REFERENCES variable (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO observation (id, value, date, variable_id) SELECT id, value, date, variable_id FROM __temp__observation');
        $this->addSql('DROP TABLE __temp__observation');
        $this->addSql('CREATE INDEX IDX_C576DBE0F3037E8E ON observation (variable_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__variable AS SELECT id, name, unit, owner_id FROM variable');
        $this->addSql('DROP TABLE variable');
        $this->addSql('CREATE TABLE variable (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, unit VARCHAR(50) NOT NULL, owner_id INTEGER NOT NULL, CONSTRAINT FK_CC4D878D7E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO variable (id, name, unit, owner_id) SELECT id, name, unit, owner_id FROM __temp__variable');
        $this->addSql('DROP TABLE __temp__variable');
        $this->addSql('CREATE INDEX IDX_CC4D878D7E3C61F9 ON variable (owner_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__observation AS SELECT id, value, date, variable_id FROM observation');
        $this->addSql('DROP TABLE observation');
        $this->addSql('CREATE TABLE observation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, value DOUBLE PRECISION NOT NULL, date DATE NOT NULL, variable_id INTEGER NOT NULL, CONSTRAINT FK_C576DBE0F3037E8E FOREIGN KEY (variable_id) REFERENCES variable (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO observation (id, value, date, variable_id) SELECT id, value, date, variable_id FROM __temp__observation');
        $this->addSql('DROP TABLE __temp__observation');
        $this->addSql('CREATE INDEX IDX_C576DBE0F3037E8E ON observation (variable_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__variable AS SELECT id, name, unit, owner_id FROM variable');
        $this->addSql('DROP TABLE variable');
        $this->addSql('CREATE TABLE variable (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, unit VARCHAR(50) NOT NULL, owner_id INTEGER NOT NULL, CONSTRAINT FK_CC4D878D7E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO variable (id, name, unit, owner_id) SELECT id, name, unit, owner_id FROM __temp__variable');
        $this->addSql('DROP TABLE __temp__variable');
        $this->addSql('CREATE INDEX IDX_CC4D878D7E3C61F9 ON variable (owner_id)');
    }
}
