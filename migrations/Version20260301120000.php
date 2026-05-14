<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260301120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create category table before later category/event alter migrations';
    }

    public function up(Schema $schema): void
    {
        $schemaManager = $this->connection->createSchemaManager();

        if (!$schemaManager->tablesExist(['category'])) {
            $this->addSql('CREATE TABLE category (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        }

        if ($schemaManager->tablesExist(['event'])) {
            $eventTable = $schemaManager->introspectTable('event');
            if (!$eventTable->hasColumn('category_id')) {
                $this->addSql('ALTER TABLE event ADD category_id INT DEFAULT NULL');
            }
        }
    }

    public function down(Schema $schema): void
    {
        $schemaManager = $this->connection->createSchemaManager();

        if ($schemaManager->tablesExist(['event'])) {
            $eventTable = $schemaManager->introspectTable('event');
            if ($eventTable->hasColumn('category_id')) {
                $this->addSql('ALTER TABLE event DROP category_id');
            }
        }

        if ($schemaManager->tablesExist(['category'])) {
            $this->addSql('DROP TABLE category');
        }
    }
}
