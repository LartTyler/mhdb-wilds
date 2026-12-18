<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261120044914 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add missions, remove deprecated skill fields on armor';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE mission_item_rewards (id INT UNSIGNED AUTO_INCREMENT NOT NULL, rewards_id INT UNSIGNED NOT NULL, item_id INT UNSIGNED NOT NULL, amount INT UNSIGNED NOT NULL, chance INT UNSIGNED NOT NULL, INDEX IDX_351575C7464448F7 (rewards_id), INDEX IDX_351575C7126F525E (item_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE mission_objectives (id INT UNSIGNED AUTO_INCREMENT NOT NULL, mission_id INT UNSIGNED NOT NULL, location_id INT UNSIGNED NOT NULL, kind VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_2EB044F7BE6CAE90 (mission_id), INDEX IDX_2EB044F764D218E (location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE mission_rewards (id INT UNSIGNED AUTO_INCREMENT NOT NULL, mission_id INT UNSIGNED NOT NULL, zenny INT UNSIGNED NOT NULL, hunter_rank_points INT UNSIGNED NOT NULL, guild_points INT UNSIGNED NOT NULL, UNIQUE INDEX UNIQ_781E8A7ABE6CAE90 (mission_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE mission_tasks (id INT UNSIGNED AUTO_INCREMENT NOT NULL, mission_id INT UNSIGNED NOT NULL, label VARCHAR(255) DEFAULT NULL, INDEX IDX_C0CE3AAABE6CAE90 (mission_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE missions (id INT UNSIGNED AUTO_INCREMENT NOT NULL, title VARCHAR(255) DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, sort INT UNSIGNED NOT NULL, game_id INT NOT NULL, kind VARCHAR(255) NOT NULL, client_name VARCHAR(255) DEFAULT NULL, level INT UNSIGNED DEFAULT NULL, icon VARCHAR(255) DEFAULT NULL, time_limit_minutes INT UNSIGNED DEFAULT NULL, lives INT UNSIGNED DEFAULT NULL, UNIQUE INDEX UNIQ_34F1D47EE48FD905 (game_id), UNIQUE INDEX UNIQ_34F1D47E3BC4BCD9E48FD905 (kind, game_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE objective_targets (id INT UNSIGNED AUTO_INCREMENT NOT NULL, objective_id INT UNSIGNED NOT NULL, monster_id INT UNSIGNED NOT NULL, kind VARCHAR(255) NOT NULL, count INT UNSIGNED DEFAULT NULL, INDEX IDX_34051A673484933 (objective_id), INDEX IDX_34051A6C5FF1223 (monster_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8 COLLATE `utf8_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_item_rewards ADD CONSTRAINT FK_351575C7464448F7 FOREIGN KEY (rewards_id) REFERENCES mission_rewards (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_item_rewards ADD CONSTRAINT FK_351575C7126F525E FOREIGN KEY (item_id) REFERENCES items (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_objectives ADD CONSTRAINT FK_2EB044F7BE6CAE90 FOREIGN KEY (mission_id) REFERENCES missions (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_objectives ADD CONSTRAINT FK_2EB044F764D218E FOREIGN KEY (location_id) REFERENCES locations (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_rewards ADD CONSTRAINT FK_781E8A7ABE6CAE90 FOREIGN KEY (mission_id) REFERENCES missions (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_tasks ADD CONSTRAINT FK_C0CE3AAABE6CAE90 FOREIGN KEY (mission_id) REFERENCES missions (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE objective_targets ADD CONSTRAINT FK_34051A673484933 FOREIGN KEY (objective_id) REFERENCES mission_objectives (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE objective_targets ADD CONSTRAINT FK_34051A6C5FF1223 FOREIGN KEY (monster_id) REFERENCES monsters (id) ON DELETE CASCADE
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_item_rewards DROP FOREIGN KEY FK_351575C7464448F7
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_item_rewards DROP FOREIGN KEY FK_351575C7126F525E
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_objectives DROP FOREIGN KEY FK_2EB044F7BE6CAE90
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_objectives DROP FOREIGN KEY FK_2EB044F764D218E
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_rewards DROP FOREIGN KEY FK_781E8A7ABE6CAE90
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mission_tasks DROP FOREIGN KEY FK_C0CE3AAABE6CAE90
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE objective_targets DROP FOREIGN KEY FK_34051A673484933
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE objective_targets DROP FOREIGN KEY FK_34051A6C5FF1223
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE mission_item_rewards
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE mission_objectives
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE mission_rewards
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE mission_tasks
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE missions
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE objective_targets
        SQL);
    }
}
