<?php
declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260801180100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Align UUID columns to VARCHAR(36) for Doctrine string VO mapping.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE aci_items MODIFY uuid VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE aci_collections MODIFY uuid VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE aci_actors MODIFY uuid VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE aci_actor_item_roles MODIFY uuid VARCHAR(36) NOT NULL, MODIFY actor_uuid VARCHAR(36) NOT NULL, MODIFY item_uuid VARCHAR(36) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE aci_items MODIFY uuid CHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE aci_collections MODIFY uuid CHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE aci_actors MODIFY uuid CHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE aci_actor_item_roles MODIFY uuid CHAR(36) NOT NULL, MODIFY actor_uuid CHAR(36) NOT NULL, MODIFY item_uuid CHAR(36) NOT NULL');
    }
}
