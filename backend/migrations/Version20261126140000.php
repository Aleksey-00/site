<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261126140000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store checkout consent flags on marathon orders';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE marathon_orders ADD consent_offer BOOLEAN DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE marathon_orders ADD consent_personal BOOLEAN DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE marathon_orders ADD consent_mailing BOOLEAN DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE marathon_orders ADD consent_reviews BOOLEAN DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE marathon_orders DROP consent_offer');
        $this->addSql('ALTER TABLE marathon_orders DROP consent_personal');
        $this->addSql('ALTER TABLE marathon_orders DROP consent_mailing');
        $this->addSql('ALTER TABLE marathon_orders DROP consent_reviews');
    }
}
