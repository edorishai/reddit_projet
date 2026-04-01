<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260401082944 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY `favoris_ibfk_1`');
        $this->addSql('ALTER TABLE favoris DROP FOREIGN KEY `favoris_ibfk_2`');
        $this->addSql('DROP TABLE favoris');
        $this->addSql('DROP TABLE roles');
        $this->addSql('ALTER TABLE commentaires DROP FOREIGN KEY `commentaires_ibfk_1`');
        $this->addSql('ALTER TABLE commentaires DROP FOREIGN KEY `commentaires_ibfk_2`');
        $this->addSql('ALTER TABLE commentaires CHANGE user_id user_id INT NOT NULL, CHANGE publication_id publication_id INT NOT NULL, CHANGE contenu contenu LONGTEXT NOT NULL, CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE commentaires ADD CONSTRAINT FK_D9BEC0C4A76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE commentaires ADD CONSTRAINT FK_D9BEC0C438B217A7 FOREIGN KEY (publication_id) REFERENCES publications (id)');
        $this->addSql('ALTER TABLE commentaires RENAME INDEX user_id TO IDX_D9BEC0C4A76ED395');
        $this->addSql('ALTER TABLE commentaires RENAME INDEX publication_id TO IDX_D9BEC0C438B217A7');
        $this->addSql('ALTER TABLE publications DROP FOREIGN KEY `publications_ibfk_1`');
        $this->addSql('ALTER TABLE publications DROP FOREIGN KEY `publications_ibfk_2`');
        $this->addSql('ALTER TABLE publications DROP type, CHANGE user_id user_id INT NOT NULL, CHANGE salon_id salon_id INT NOT NULL, CHANGE contenu contenu LONGTEXT NOT NULL, CHANGE image_url image_url JSON DEFAULT NULL, CHANGE score score INT DEFAULT 0 NOT NULL, CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE publications ADD CONSTRAINT FK_32783AF44C91BDE4 FOREIGN KEY (salon_id) REFERENCES salons (id)');
        $this->addSql('ALTER TABLE publications ADD CONSTRAINT FK_32783AF4A76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE publications RENAME INDEX salon_id TO IDX_32783AF44C91BDE4');
        $this->addSql('ALTER TABLE publications RENAME INDEX user_id TO IDX_32783AF4A76ED395');
        $this->addSql('DROP INDEX slug ON salons');
        $this->addSql('DROP INDEX nom ON salons');
        $this->addSql('ALTER TABLE salons ADD avatar VARCHAR(255) DEFAULT NULL, ADD banner VARCHAR(255) DEFAULT NULL, CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE description description LONGTEXT DEFAULT NULL, CHANGE slug slug VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE users DROP FOREIGN KEY `users_ibfk_1`');
        $this->addSql('DROP INDEX role_id ON users');
        $this->addSql('ALTER TABLE users DROP role_id, DROP created_at, CHANGE avatar_url avatar_url VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE users RENAME INDEX pseudo TO UNIQ_1483A5E986CC499D');
        $this->addSql('ALTER TABLE users RENAME INDEX email TO UNIQ_1483A5E9E7927C74');
        $this->addSql('ALTER TABLE votes DROP FOREIGN KEY `votes_ibfk_1`');
        $this->addSql('DROP INDEX unique_vote ON votes');
        $this->addSql('ALTER TABLE votes CHANGE user_id user_id INT NOT NULL, CHANGE publication_id publication_id INT NOT NULL, CHANGE valeur valeur SMALLINT NOT NULL');
        $this->addSql('ALTER TABLE votes ADD CONSTRAINT FK_518B7ACFA76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE votes RENAME INDEX publication_id TO IDX_518B7ACF38B217A7');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE favoris (user_id INT NOT NULL, publication_id INT NOT NULL, INDEX publication_id (publication_id), INDEX IDX_8933C432A76ED395 (user_id), PRIMARY KEY (user_id, publication_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE roles (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(30) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, UNIQUE INDEX nom (nom), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT `favoris_ibfk_1` FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE favoris ADD CONSTRAINT `favoris_ibfk_2` FOREIGN KEY (publication_id) REFERENCES publications (id) ON DELETE CASCADE');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE commentaires DROP FOREIGN KEY FK_D9BEC0C4A76ED395');
        $this->addSql('ALTER TABLE commentaires DROP FOREIGN KEY FK_D9BEC0C438B217A7');
        $this->addSql('ALTER TABLE commentaires CHANGE contenu contenu TEXT NOT NULL, CHANGE created_at created_at DATETIME DEFAULT \'current_timestamp()\', CHANGE user_id user_id INT DEFAULT NULL, CHANGE publication_id publication_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE commentaires ADD CONSTRAINT `commentaires_ibfk_1` FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE commentaires ADD CONSTRAINT `commentaires_ibfk_2` FOREIGN KEY (publication_id) REFERENCES publications (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE commentaires RENAME INDEX idx_d9bec0c438b217a7 TO publication_id');
        $this->addSql('ALTER TABLE commentaires RENAME INDEX idx_d9bec0c4a76ed395 TO user_id');
        $this->addSql('ALTER TABLE publications DROP FOREIGN KEY FK_32783AF44C91BDE4');
        $this->addSql('ALTER TABLE publications DROP FOREIGN KEY FK_32783AF4A76ED395');
        $this->addSql('ALTER TABLE publications ADD type ENUM(\'article\', \'screenshot\', \'bon_plan\', \'lien\') DEFAULT \'\'\'article\'\'\', CHANGE contenu contenu TEXT DEFAULT NULL, CHANGE image_url image_url VARCHAR(255) DEFAULT \'NULL\', CHANGE created_at created_at DATETIME DEFAULT \'current_timestamp()\', CHANGE score score INT DEFAULT 0, CHANGE salon_id salon_id INT DEFAULT NULL, CHANGE user_id user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE publications ADD CONSTRAINT `publications_ibfk_1` FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE publications ADD CONSTRAINT `publications_ibfk_2` FOREIGN KEY (salon_id) REFERENCES salons (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE publications RENAME INDEX idx_32783af44c91bde4 TO salon_id');
        $this->addSql('ALTER TABLE publications RENAME INDEX idx_32783af4a76ed395 TO user_id');
        $this->addSql('ALTER TABLE salons DROP avatar, DROP banner, CHANGE nom nom VARCHAR(50) NOT NULL, CHANGE slug slug VARCHAR(50) DEFAULT \'NULL\', CHANGE description description TEXT DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX slug ON salons (slug)');
        $this->addSql('CREATE UNIQUE INDEX nom ON salons (nom)');
        $this->addSql('ALTER TABLE users ADD role_id INT DEFAULT 3, ADD created_at DATETIME DEFAULT \'current_timestamp()\', CHANGE avatar_url avatar_url VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE users ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX role_id ON users (role_id)');
        $this->addSql('ALTER TABLE users RENAME INDEX uniq_1483a5e986cc499d TO pseudo');
        $this->addSql('ALTER TABLE users RENAME INDEX uniq_1483a5e9e7927c74 TO email');
        $this->addSql('ALTER TABLE votes DROP FOREIGN KEY FK_518B7ACFA76ED395');
        $this->addSql('ALTER TABLE votes CHANGE valeur valeur TINYINT DEFAULT NULL, CHANGE user_id user_id INT DEFAULT NULL, CHANGE publication_id publication_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE votes ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('CREATE UNIQUE INDEX unique_vote ON votes (user_id, publication_id)');
        $this->addSql('ALTER TABLE votes RENAME INDEX idx_518b7acf38b217a7 TO publication_id');
    }
}
