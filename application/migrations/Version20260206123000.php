<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260206123000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add customer, project, time_entry, invoice and invoice_time_entry tables and relations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE customer (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, firstname VARCHAR(255) DEFAULT NULL, lastname VARCHAR(255) DEFAULT NULL, company_name VARCHAR(255) DEFAULT NULL, street VARCHAR(255) DEFAULT NULL, housenumber VARCHAR(10) DEFAULT NULL, plz VARCHAR(255) DEFAULT NULL, city VARCHAR(255) DEFAULT NULL, is_active TINYINT(1) NOT NULL, email VARCHAR(255) DEFAULT NULL, phone VARCHAR(255) DEFAULT NULL, primary_color VARCHAR(7) DEFAULT NULL, secondary_color VARCHAR(7) DEFAULT NULL, accent_color VARCHAR(7) DEFAULT NULL, logo VARCHAR(255) DEFAULT NULL, website VARCHAR(255) DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, linkedin VARCHAR(255) DEFAULT NULL, xing VARCHAR(255) DEFAULT NULL, facebook VARCHAR(255) DEFAULT NULL, instagram VARCHAR(255) DEFAULT NULL, github VARCHAR(255) DEFAULT NULL, mobile VARCHAR(255) DEFAULT NULL, fax VARCHAR(255) DEFAULT NULL, INDEX IDX_CUSTOMER_USER (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');

        $this->addSql('CREATE TABLE project (id INT AUTO_INCREMENT NOT NULL, customer_id INT NOT NULL, title VARCHAR(255) DEFAULT NULL, description LONGTEXT DEFAULT NULL, start_date DATE DEFAULT NULL, end_date DATE DEFAULT NULL, INDEX IDX_PROJECT_CUSTOMER (customer_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');

        $this->addSql('CREATE TABLE time_entry (id INT AUTO_INCREMENT NOT NULL, project_id INT NOT NULL, date DATE DEFAULT NULL, hours NUMERIC(5,2) NOT NULL, description LONGTEXT DEFAULT NULL, invoiced TINYINT(1) NOT NULL, status VARCHAR(20) DEFAULT NULL, price NUMERIC(5,2) NOT NULL, INDEX IDX_TIMEENTRY_PROJECT (project_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');

        $this->addSql('CREATE TABLE invoice (id INT AUTO_INCREMENT NOT NULL, customer_id INT NOT NULL, invoice_date DATE DEFAULT NULL, total_amount NUMERIC(10,2) NOT NULL, status VARCHAR(20) DEFAULT NULL, name VARCHAR(50) DEFAULT NULL, INDEX IDX_INVOICE_CUSTOMER (customer_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');

        $this->addSql('CREATE TABLE invoice_time_entry (invoice_id INT NOT NULL, time_entry_id INT NOT NULL, INDEX IDX_INVTIME_INVOICE (invoice_id), INDEX IDX_INVTIME_TIMEENTRY (time_entry_id), PRIMARY KEY(invoice_id, time_entry_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');

        $this->addSql('ALTER TABLE customer ADD CONSTRAINT FK_CUSTOMER_USER FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE project ADD CONSTRAINT FK_PROJECT_CUSTOMER FOREIGN KEY (customer_id) REFERENCES customer (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE time_entry ADD CONSTRAINT FK_TIMEENTRY_PROJECT FOREIGN KEY (project_id) REFERENCES project (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE invoice ADD CONSTRAINT FK_INVOICE_CUSTOMER FOREIGN KEY (customer_id) REFERENCES customer (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE invoice_time_entry ADD CONSTRAINT FK_INVTIME_INVOICE FOREIGN KEY (invoice_id) REFERENCES invoice (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE invoice_time_entry ADD CONSTRAINT FK_INVTIME_TIMEENTRY FOREIGN KEY (time_entry_id) REFERENCES time_entry (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE invoice_time_entry DROP FOREIGN KEY FK_INVTIME_TIMEENTRY');
        $this->addSql('ALTER TABLE invoice_time_entry DROP FOREIGN KEY FK_INVTIME_INVOICE');
        $this->addSql('ALTER TABLE invoice DROP FOREIGN KEY FK_INVOICE_CUSTOMER');
        $this->addSql('ALTER TABLE time_entry DROP FOREIGN KEY FK_TIMEENTRY_PROJECT');
        $this->addSql('ALTER TABLE project DROP FOREIGN KEY FK_PROJECT_CUSTOMER');
        $this->addSql('ALTER TABLE customer DROP FOREIGN KEY FK_CUSTOMER_USER');

        $this->addSql('DROP TABLE invoice_time_entry');
        $this->addSql('DROP TABLE invoice');
        $this->addSql('DROP TABLE time_entry');
        $this->addSql('DROP TABLE project');
        $this->addSql('DROP TABLE customer');
    }
}
