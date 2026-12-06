<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261206161053 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE avion (id INT AUTO_INCREMENT NOT NULL, immatriculation VARCHAR(20) NOT NULL, modele VARCHAR(100) NOT NULL, capacite INT NOT NULL, statut VARCHAR(20) NOT NULL, compagnie_id INT NOT NULL, UNIQUE INDEX UNIQ_234D9D38BE73422E (immatriculation), INDEX IDX_234D9D3852FBE437 (compagnie_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE compagnie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, code_iata VARCHAR(2) NOT NULL, pays VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_A26209686C6E55B5 (nom), UNIQUE INDEX UNIQ_A26209686972417F (code_iata), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE passager (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, telephone VARCHAR(20) DEFAULT NULL, passeport_id INT NOT NULL, UNIQUE INDEX UNIQ_BFF42EE9E7927C74 (email), UNIQUE INDEX UNIQ_BFF42EE9691B94D5 (passeport_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE passeport (id INT AUTO_INCREMENT NOT NULL, numero VARCHAR(20) NOT NULL, pays_emission VARCHAR(100) NOT NULL, date_expiration DATE NOT NULL, UNIQUE INDEX UNIQ_69DAB86AF55AE19E (numero), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE reservation (id INT AUTO_INCREMENT NOT NULL, siege INT NOT NULL, date_reservation DATETIME NOT NULL, vol_id INT NOT NULL, passager_id INT NOT NULL, UNIQUE INDEX uniq_vol_siege (vol_id, siege), UNIQUE INDEX uniq_vol_passager (vol_id, passager_id), INDEX IDX_42C849559F2BFB7A (vol_id), INDEX IDX_42C8495571A51189 (passager_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE vol (id INT AUTO_INCREMENT NOT NULL, numero_vol VARCHAR(10) NOT NULL, destination VARCHAR(100) NOT NULL, date_depart DATETIME NOT NULL, compagnie_id INT NOT NULL, avion_id INT NOT NULL, UNIQUE INDEX UNIQ_95C97EB3C0B115C (numero_vol), INDEX IDX_95C97EB52FBE437 (compagnie_id), INDEX IDX_95C97EB80BBB841 (avion_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE avion ADD CONSTRAINT FK_234D9D3852FBE437 FOREIGN KEY (compagnie_id) REFERENCES compagnie (id)');
        $this->addSql('ALTER TABLE passager ADD CONSTRAINT FK_BFF42EE9691B94D5 FOREIGN KEY (passeport_id) REFERENCES passeport (id)');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C849559F2BFB7A FOREIGN KEY (vol_id) REFERENCES vol (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C8495571A51189 FOREIGN KEY (passager_id) REFERENCES passager (id)');
        $this->addSql('ALTER TABLE vol ADD CONSTRAINT FK_95C97EB52FBE437 FOREIGN KEY (compagnie_id) REFERENCES compagnie (id)');
        $this->addSql('ALTER TABLE vol ADD CONSTRAINT FK_95C97EB80BBB841 FOREIGN KEY (avion_id) REFERENCES avion (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE avion DROP FOREIGN KEY FK_234D9D3852FBE437');
        $this->addSql('ALTER TABLE passager DROP FOREIGN KEY FK_BFF42EE9691B94D5');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C849559F2BFB7A');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C8495571A51189');
        $this->addSql('ALTER TABLE vol DROP FOREIGN KEY FK_95C97EB52FBE437');
        $this->addSql('ALTER TABLE vol DROP FOREIGN KEY FK_95C97EB80BBB841');
        $this->addSql('DROP TABLE avion');
        $this->addSql('DROP TABLE compagnie');
        $this->addSql('DROP TABLE passager');
        $this->addSql('DROP TABLE passeport');
        $this->addSql('DROP TABLE reservation');
        $this->addSql('DROP TABLE vol');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
