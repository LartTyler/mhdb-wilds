<?php
	declare(strict_types = 1);

	namespace DoctrineMigrations;

	use Doctrine\DBAL\Schema\Schema;
	use Doctrine\Migrations\AbstractMigration;

	final class Version20261218040359 extends AbstractMigration {
		public function getDescription(): string {
			return 'Remove length limit from mission description';
		}

		public function up(Schema $schema): void {
			// this up() migration is auto-generated, please modify it to your needs
			$this->addSql(
				<<<'SQL'
					ALTER TABLE missions CHANGE description description LONGTEXT DEFAULT NULL
				SQL,
			);
		}

		public function down(Schema $schema): void {
			// this down() migration is auto-generated, please modify it to your needs
			$this->addSql(
				<<<'SQL'
					ALTER TABLE missions CHANGE description description VARCHAR(255) DEFAULT NULL
				SQL,
			);
		}
	}
