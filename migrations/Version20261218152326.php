<?php
	declare(strict_types = 1);

	namespace DoctrineMigrations;

	use Doctrine\DBAL\Schema\Schema;
	use Doctrine\Migrations\AbstractMigration;

	final class Version20261218152326 extends AbstractMigration {
		public function getDescription(): string {
			return 'Add chapter property to missions';
		}

		public function up(Schema $schema): void {
			// this up() migration is auto-generated, please modify it to your needs
			$this->addSql(
				<<<'SQL'
					ALTER TABLE missions ADD chapter JSON DEFAULT NULL COMMENT '(DC2Type:json_document)'
				SQL,
			);
		}

		public function down(Schema $schema): void {
			// this down() migration is auto-generated, please modify it to your needs
			$this->addSql(
				<<<'SQL'
					ALTER TABLE missions DROP chapter
				SQL,
			);
		}
	}
