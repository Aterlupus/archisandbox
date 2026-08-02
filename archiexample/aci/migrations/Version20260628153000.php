<?php
declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260628153000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create ACI item, collection, actor, membership, and actor-item role tables.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE aci_items (
            id INT AUTO_INCREMENT NOT NULL,
            uuid VARCHAR(36) NOT NULL,
            name VARCHAR(255) NOT NULL,
            description LONGTEXT NOT NULL,
            status VARCHAR(32) NOT NULL,
            type VARCHAR(32) NOT NULL,
            version INT NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            UNIQUE INDEX uniq_aci_items_uuid (uuid),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE aci_collections (
            id INT AUTO_INCREMENT NOT NULL,
            uuid VARCHAR(36) NOT NULL,
            name VARCHAR(255) NOT NULL,
            description LONGTEXT NOT NULL,
            version INT NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            UNIQUE INDEX uniq_aci_collections_uuid (uuid),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE aci_collection_items (
            id INT AUTO_INCREMENT NOT NULL,
            collection_uuid VARCHAR(36) NOT NULL,
            item_uuid VARCHAR(36) NOT NULL,
            UNIQUE INDEX uniq_aci_collection_item (collection_uuid, item_uuid),
            INDEX idx_aci_collection_items_collection_uuid (collection_uuid),
            INDEX idx_aci_collection_items_item_uuid (item_uuid),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE aci_actors (
            id INT AUTO_INCREMENT NOT NULL,
            uuid VARCHAR(36) NOT NULL,
            name VARCHAR(255) NOT NULL,
            description LONGTEXT NOT NULL,
            type VARCHAR(32) NOT NULL,
            roles JSON NOT NULL,
            version INT NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            UNIQUE INDEX uniq_aci_actors_uuid (uuid),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE aci_actor_item_roles (
            id INT AUTO_INCREMENT NOT NULL,
            uuid VARCHAR(36) NOT NULL,
            actor_uuid VARCHAR(36) NOT NULL,
            item_uuid VARCHAR(36) NOT NULL,
            role VARCHAR(32) NOT NULL,
            version INT NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME DEFAULT NULL,
            UNIQUE INDEX uniq_aci_actor_item_roles_uuid (uuid),
            UNIQUE INDEX uniq_aci_actor_item_role_assignment (actor_uuid, item_uuid),
            INDEX idx_aci_actor_item_roles_actor_uuid (actor_uuid),
            INDEX idx_aci_actor_item_roles_item_uuid (item_uuid),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE aci_actor_item_roles');
        $this->addSql('DROP TABLE aci_actors');
        $this->addSql('DROP TABLE aci_collection_items');
        $this->addSql('DROP TABLE aci_collections');
        $this->addSql('DROP TABLE aci_items');
    }
}
