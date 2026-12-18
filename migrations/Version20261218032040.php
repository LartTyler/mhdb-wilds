<?php
	declare(strict_types = 1);

	namespace DoctrineMigrations;

	use Doctrine\DBAL\Schema\Schema;
	use Doctrine\Migrations\AbstractMigration;

	final class Version20261218032040 extends AbstractMigration {
		public function getDescription(): string {
			return 'Add small monster support';
		}

		public function up(Schema $schema): void {
			// this up() migration is auto-generated, please modify it to your needs
			$this->addSql(
				<<<'SQL'
					ALTER TABLE monsters CHANGE size_base size_base DOUBLE PRECISION DEFAULT NULL, CHANGE size_mini size_mini DOUBLE PRECISION DEFAULT NULL, CHANGE size_silver size_silver DOUBLE PRECISION DEFAULT NULL, CHANGE size_gold size_gold DOUBLE PRECISION DEFAULT NULL
				SQL,
			);
		}

		public function down(Schema $schema): void {
			// this down() migration is auto-generated, please modify it to your needs
			$this->addSql(
				<<<'SQL'
					ALTER TABLE monsters CHANGE size_base size_base DOUBLE PRECISION NOT NULL, CHANGE size_mini size_mini DOUBLE PRECISION NOT NULL, CHANGE size_silver size_silver DOUBLE PRECISION NOT NULL, CHANGE size_gold size_gold DOUBLE PRECISION NOT NULL
				SQL,
			);
		}
	}
