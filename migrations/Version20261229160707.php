<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261229160707 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE evenement ADD titre VARCHAR(255) NOT NULL, ADD description LONGTEXT NOT NULL, ADD lieu VARCHAR(255) NOT NULL, ADD date_evenement DATETIME NOT NULL, ADD capacite INT NOT NULL');
        $this->addSql('ALTER TABLE participant ADD nom VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE evenement DROP titre, DROP description, DROP lieu, DROP date_evenement, DROP capacite');
        $this->addSql('ALTER TABLE participant DROP nom');
    }
}
