<?php
	declare(strict_types = 1);

	namespace DoctrineMigrations;

	use Doctrine\DBAL\Schema\Schema;
	use Doctrine\Migrations\AbstractMigration;

	/**
	 * Auto-generated Migration: Please modify to your needs!
	 */
	final class Version20261218170716 extends AbstractMigration {
		public function getDescription(): string {
			return 'Remove deprecated set and group bonus properties from armor sets';
		}

		public function up(Schema $schema): void {
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_sets DROP FOREIGN KEY FK_7C8A0B1069545666
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_sets DROP FOREIGN KEY FK_7C8A0B1060641A19
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_set_bonuses DROP FOREIGN KEY FK_FC4A63D15585C142
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_set_bonus_ranks DROP FOREIGN KEY FK_5DF784FC5585C142
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_set_bonus_ranks DROP FOREIGN KEY FK_5DF784FC69545666
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					DROP TABLE armor_set_bonuses
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					DROP TABLE armor_set_bonus_ranks
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					DROP INDEX IDX_7C8A0B1069545666 ON armor_sets
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					DROP INDEX IDX_7C8A0B1060641A19 ON armor_sets
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_sets DROP bonus_id, DROP group_bonus_id
				SQL,
			);
		}

		public function down(Schema $schema): void {
			$this->addSql(
				<<<'SQL'
					CREATE TABLE armor_set_bonuses (id INT UNSIGNED AUTO_INCREMENT NOT NULL, skill_id INT UNSIGNED NOT NULL, INDEX IDX_FC4A63D15585C142 (skill_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_unicode_ci` ENGINE = InnoDB COMMENT = '' 
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					CREATE TABLE armor_set_bonus_ranks (id INT UNSIGNED AUTO_INCREMENT NOT NULL, bonus_id INT UNSIGNED DEFAULT NULL, skill_id INT UNSIGNED DEFAULT NULL, pieces INT UNSIGNED NOT NULL, INDEX IDX_5DF784FC69545666 (bonus_id), INDEX IDX_5DF784FC5585C142 (skill_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_unicode_ci` ENGINE = InnoDB COMMENT = '' 
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_set_bonuses ADD CONSTRAINT FK_FC4A63D15585C142 FOREIGN KEY (skill_id) REFERENCES skills (id) ON DELETE CASCADE
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_set_bonus_ranks ADD CONSTRAINT FK_5DF784FC5585C142 FOREIGN KEY (skill_id) REFERENCES skill_ranks (id)
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_set_bonus_ranks ADD CONSTRAINT FK_5DF784FC69545666 FOREIGN KEY (bonus_id) REFERENCES armor_set_bonuses (id) ON DELETE CASCADE
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_sets ADD bonus_id INT UNSIGNED DEFAULT NULL, ADD group_bonus_id INT UNSIGNED DEFAULT NULL
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_sets ADD CONSTRAINT FK_7C8A0B1069545666 FOREIGN KEY (bonus_id) REFERENCES armor_set_bonuses (id) ON DELETE SET NULL
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					ALTER TABLE armor_sets ADD CONSTRAINT FK_7C8A0B1060641A19 FOREIGN KEY (group_bonus_id) REFERENCES armor_set_bonuses (id) ON DELETE SET NULL
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					CREATE INDEX IDX_7C8A0B1069545666 ON armor_sets (bonus_id)
				SQL,
			);
			$this->addSql(
				<<<'SQL'
					CREATE INDEX IDX_7C8A0B1060641A19 ON armor_sets (group_bonus_id)
				SQL,
			);
		}
	}
