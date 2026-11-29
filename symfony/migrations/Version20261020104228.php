<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;


final class Version20261020104228 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE comment DROP status');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE comment ADD status VARCHAR(20) NOT NULL');
    }
}
