<?php
declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260801180000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store collection item UUIDs as JSON on aci_collections; drop aci_collection_items.';
    }

    public function up(Schema $schema): void
    {
        $columns = $this->connection->createSchemaManager()->listTableColumns('aci_collections');
        if (!isset($columns['item_uuids'])) {
            $this->addSql('ALTER TABLE aci_collections ADD item_uuids JSON NOT NULL');
            $this->addSql("UPDATE aci_collections SET item_uuids = CAST('[]' AS JSON)");
        }

        $this->addSql(
            "UPDATE aci_collections c
             SET item_uuids = COALESCE((
                 SELECT CAST(CONCAT('[', GROUP_CONCAT(JSON_QUOTE(ci.item_uuid) ORDER BY ci.id SEPARATOR ','), ']') AS JSON)
                 FROM aci_collection_items ci
                 WHERE ci.collection_uuid = c.uuid
             ), CAST('[]' AS JSON))"
        );
        $this->addSql('DROP TABLE IF EXISTS aci_collection_items');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('CREATE TABLE aci_collection_items (
            id INT AUTO_INCREMENT NOT NULL,
            collection_uuid CHAR(36) NOT NULL,
            item_uuid CHAR(36) NOT NULL,
            UNIQUE INDEX uniq_aci_collection_item (collection_uuid, item_uuid),
            INDEX idx_aci_collection_items_collection_uuid (collection_uuid),
            INDEX idx_aci_collection_items_item_uuid (item_uuid),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql(
            "INSERT INTO aci_collection_items (collection_uuid, item_uuid)
             SELECT c.uuid, jt.item_uuid
             FROM aci_collections c
             JOIN JSON_TABLE(c.item_uuids, '\$[*]' COLUMNS (item_uuid CHAR(36) PATH '\$')) jt"
        );

        $this->addSql('ALTER TABLE aci_collections DROP item_uuids');
    }
}
