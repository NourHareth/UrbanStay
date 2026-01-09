<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260109100324 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event CHANGE price price DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE image DROP FOREIGN KEY fk_image_event');
        $this->addSql('DROP INDEX fk_image_event ON image');
        $this->addSql('ALTER TABLE image DROP event_id, CHANGE mime_type mime_type VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE image RENAME INDEX fk_image_room TO IDX_C53D045F549213EC');
        $this->addSql('ALTER TABLE image RENAME INDEX fk_image_service TO IDX_C53D045FED5CA9E6');
        $this->addSql('ALTER TABLE payment RENAME INDEX reservation_id TO UNIQ_6D28840DB83297E7');
        $this->addSql('ALTER TABLE property CHANGE size size DOUBLE PRECISION DEFAULT NULL, CHANGE shortdescription shortdescription VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY fk_reservation_room');
        $this->addSql('DROP INDEX fk_reservation_room ON reservation');
        $this->addSql('ALTER TABLE reservation DROP property_id');
        $this->addSql('ALTER TABLE reservation RENAME INDEX fk_reservation_user TO IDX_42C84955A76ED395');
        $this->addSql('ALTER TABLE reservation RENAME INDEX fk_reservation_staff TO IDX_42C84955D4D57CD');
        $this->addSql('ALTER TABLE reservation_service RENAME INDEX fk_rs_service TO IDX_86082157ED5CA9E6');
        $this->addSql('ALTER TABLE review CHANGE commentaire commentaire VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE service CHANGE servtime servtime VARCHAR(255) DEFAULT NULL, CHANGE location location VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE user CHANGE roles roles JSON NOT NULL');
        $this->addSql('ALTER TABLE user RENAME INDEX email TO UNIQ_8D93D649E7927C74');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE messenger_messages RENAME INDEX idx_queue_name TO IDX_75EA56E0FB7336F0');
        $this->addSql('ALTER TABLE messenger_messages RENAME INDEX idx_available_at TO IDX_75EA56E0E3BD61CE');
        $this->addSql('ALTER TABLE messenger_messages RENAME INDEX idx_delivered_at TO IDX_75EA56E016BA31DB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event CHANGE price price DOUBLE PRECISION DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE image ADD event_id INT DEFAULT NULL, CHANGE mime_type mime_type VARCHAR(100) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE image ADD CONSTRAINT fk_image_event FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('CREATE INDEX fk_image_event ON image (event_id)');
        $this->addSql('ALTER TABLE image RENAME INDEX idx_c53d045f549213ec TO fk_image_room');
        $this->addSql('ALTER TABLE image RENAME INDEX idx_c53d045fed5ca9e6 TO fk_image_service');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE messenger_messages RENAME INDEX idx_75ea56e0e3bd61ce TO idx_available_at');
        $this->addSql('ALTER TABLE messenger_messages RENAME INDEX idx_75ea56e016ba31db TO idx_delivered_at');
        $this->addSql('ALTER TABLE messenger_messages RENAME INDEX idx_75ea56e0fb7336f0 TO idx_queue_name');
        $this->addSql('ALTER TABLE payment RENAME INDEX uniq_6d28840db83297e7 TO reservation_id');
        $this->addSql('ALTER TABLE property CHANGE size size DOUBLE PRECISION DEFAULT \'NULL\', CHANGE shortdescription shortdescription VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE reservation ADD property_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT fk_reservation_room FOREIGN KEY (property_id) REFERENCES property (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX fk_reservation_room ON reservation (property_id)');
        $this->addSql('ALTER TABLE reservation RENAME INDEX idx_42c84955d4d57cd TO fk_reservation_staff');
        $this->addSql('ALTER TABLE reservation RENAME INDEX idx_42c84955a76ed395 TO fk_reservation_user');
        $this->addSql('ALTER TABLE reservation_service RENAME INDEX idx_86082157ed5ca9e6 TO fk_rs_service');
        $this->addSql('ALTER TABLE review CHANGE commentaire commentaire VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE service CHANGE servtime servtime VARCHAR(255) DEFAULT \'NULL\', CHANGE location location VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE `user` CHANGE roles roles LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE `user` RENAME INDEX uniq_8d93d649e7927c74 TO email');
    }
}
