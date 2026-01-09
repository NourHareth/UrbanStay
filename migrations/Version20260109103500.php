<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260109103500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add nullable service_id column to image and FK -> service(id)';
    }

    public function up(Schema $schema): void
    {
        // Add service_id column (nullable)
        $this->addSql('ALTER TABLE image ADD service_id INT DEFAULT NULL');
        // Add index
        $this->addSql('CREATE INDEX IDX_IMAGE_SERVICE ON image (service_id)');
        // Add foreign key constraint (MySQL syntax)
        $this->addSql('ALTER TABLE image ADD CONSTRAINT FK_IMAGE_SERVICE FOREIGN KEY (service_id) REFERENCES service (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // Drop FK and index and column
        $this->addSql('ALTER TABLE image DROP FOREIGN KEY FK_IMAGE_SERVICE');
        $this->addSql('DROP INDEX IDX_IMAGE_SERVICE ON image');
        $this->addSql('ALTER TABLE image DROP service_id');
    }
}
