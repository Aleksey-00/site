<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261023120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create marathon orders table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE marathon_orders (
            id CHAR(36) NOT NULL,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(180) NOT NULL,
            telegram VARCHAR(64) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            status VARCHAR(20) NOT NULL,
            yookassa_payment_id VARCHAR(64) DEFAULT NULL,
            amount VARCHAR(16) NOT NULL,
            currency VARCHAR(3) NOT NULL,
            source VARCHAR(64) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            paid_at DATETIME DEFAULT NULL,
            email_sent_at DATETIME DEFAULT NULL,
            PRIMARY KEY(id)
        )');
        $this->addSql('CREATE INDEX idx_marathon_orders_email ON marathon_orders (email)');
        $this->addSql('CREATE UNIQUE INDEX uniq_marathon_orders_payment ON marathon_orders (yookassa_payment_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE marathon_orders');
    }
}
