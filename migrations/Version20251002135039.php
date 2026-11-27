<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251002135039 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajout du statut aux contacts.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE contact ADD status VARCHAR(20) DEFAULT 'new' NOT NULL");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE contact DROP status');
    }
}
