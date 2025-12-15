<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251215120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Initial payroll schema';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE employee (id INT AUTO_INCREMENT NOT NULL, full_name VARCHAR(255) NOT NULL, iin VARCHAR(12) NOT NULL, bank_account VARCHAR(34) NOT NULL, employment_type VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_5D9F75A63B19C41 (iin), PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8MB4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE payment_period (id INT AUTO_INCREMENT NOT NULL, start_date DATE NOT NULL, end_date DATE NOT NULL, status VARCHAR(20) NOT NULL, approved_at DATETIME DEFAULT NULL, implemented_at DATETIME DEFAULT NULL, notes LONGTEXT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8MB4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE accrual (id INT AUTO_INCREMENT NOT NULL, employee_id INT NOT NULL, period_id INT NOT NULL, type VARCHAR(100) NOT NULL, amount NUMERIC(14, 2) NOT NULL, meta JSON DEFAULT NULL, created_at DATETIME NOT NULL, INDEX IDX_EC83AA9F8C03F15C (employee_id), INDEX IDX_EC83AA9FEC8B7ADE (period_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8MB4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE retention (id INT AUTO_INCREMENT NOT NULL, employee_id INT NOT NULL, period_id INT NOT NULL, type VARCHAR(100) NOT NULL, amount NUMERIC(14, 2) NOT NULL, meta JSON DEFAULT NULL, created_at DATETIME NOT NULL, INDEX IDX_5F63F3B98C03F15C (employee_id), INDEX IDX_5F63F3B9EC8B7ADE (period_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8MB4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE salary_calculation (id INT AUTO_INCREMENT NOT NULL, employee_id INT NOT NULL, period_id INT NOT NULL, gross_amount NUMERIC(14, 2) NOT NULL, net_amount NUMERIC(14, 2) NOT NULL, tax_amount NUMERIC(14, 2) NOT NULL, deduction_amount NUMERIC(14, 2) NOT NULL, processing_amount NUMERIC(14, 2) NOT NULL, currency VARCHAR(3) NOT NULL, calculated_at DATETIME DEFAULT NULL, details JSON DEFAULT NULL, INDEX IDX_71BB2B638C03F15C (employee_id), INDEX IDX_71BB2B63EC8B7ADE (period_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8MB4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tax_rule (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, effective_from DATE NOT NULL, effective_to DATE DEFAULT NULL, brackets JSON NOT NULL, metadata JSON DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8MB4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE pay_sheet (id INT AUTO_INCREMENT NOT NULL, employee_id INT NOT NULL, period_id INT NOT NULL, pdf_path VARCHAR(255) DEFAULT NULL, status VARCHAR(20) NOT NULL, generated_at DATETIME DEFAULT NULL, context JSON DEFAULT NULL, INDEX IDX_ECA8368D8C03F15C (employee_id), INDEX IDX_ECA8368DEC8B7ADE (period_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8MB4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE adjustment (id INT AUTO_INCREMENT NOT NULL, employee_id INT DEFAULT NULL, period_id INT DEFAULT NULL, field VARCHAR(100) NOT NULL, old_value JSON DEFAULT NULL, new_value JSON DEFAULT NULL, reason LONGTEXT NOT NULL, created_by VARCHAR(150) NOT NULL, created_at DATETIME NOT NULL, context JSON DEFAULT NULL, INDEX IDX_7AF72DD98C03F15C (employee_id), INDEX IDX_7AF72DD9EC8B7ADE (period_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8MB4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('ALTER TABLE accrual ADD CONSTRAINT FK_EC83AA9F8C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE accrual ADD CONSTRAINT FK_EC83AA9FEC8B7ADE FOREIGN KEY (period_id) REFERENCES payment_period (id)');
        $this->addSql('ALTER TABLE retention ADD CONSTRAINT FK_5F63F3B98C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE retention ADD CONSTRAINT FK_5F63F3B9EC8B7ADE FOREIGN KEY (period_id) REFERENCES payment_period (id)');
        $this->addSql('ALTER TABLE salary_calculation ADD CONSTRAINT FK_71BB2B638C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE salary_calculation ADD CONSTRAINT FK_71BB2B63EC8B7ADE FOREIGN KEY (period_id) REFERENCES payment_period (id)');
        $this->addSql('ALTER TABLE pay_sheet ADD CONSTRAINT FK_ECA8368D8C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE pay_sheet ADD CONSTRAINT FK_ECA8368DEC8B7ADE FOREIGN KEY (period_id) REFERENCES payment_period (id)');
        $this->addSql('ALTER TABLE adjustment ADD CONSTRAINT FK_7AF72DD98C03F15C FOREIGN KEY (employee_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE adjustment ADD CONSTRAINT FK_7AF72DD9EC8B7ADE FOREIGN KEY (period_id) REFERENCES payment_period (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE accrual DROP FOREIGN KEY FK_EC83AA9F8C03F15C');
        $this->addSql('ALTER TABLE accrual DROP FOREIGN KEY FK_EC83AA9FEC8B7ADE');
        $this->addSql('ALTER TABLE retention DROP FOREIGN KEY FK_5F63F3B98C03F15C');
        $this->addSql('ALTER TABLE retention DROP FOREIGN KEY FK_5F63F3B9EC8B7ADE');
        $this->addSql('ALTER TABLE salary_calculation DROP FOREIGN KEY FK_71BB2B638C03F15C');
        $this->addSql('ALTER TABLE salary_calculation DROP FOREIGN KEY FK_71BB2B63EC8B7ADE');
        $this->addSql('ALTER TABLE pay_sheet DROP FOREIGN KEY FK_ECA8368D8C03F15C');
        $this->addSql('ALTER TABLE pay_sheet DROP FOREIGN KEY FK_ECA8368DEC8B7ADE');
        $this->addSql('ALTER TABLE adjustment DROP FOREIGN KEY FK_7AF72DD98C03F15C');
        $this->addSql('ALTER TABLE adjustment DROP FOREIGN KEY FK_7AF72DD9EC8B7ADE');

        $this->addSql('DROP TABLE adjustment');
        $this->addSql('DROP TABLE pay_sheet');
        $this->addSql('DROP TABLE tax_rule');
        $this->addSql('DROP TABLE salary_calculation');
        $this->addSql('DROP TABLE retention');
        $this->addSql('DROP TABLE accrual');
        $this->addSql('DROP TABLE payment_period');
        $this->addSql('DROP TABLE employee');
    }
}

