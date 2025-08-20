<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250719195127 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE abonnement (id INT AUTO_INCREMENT NOT NULL, forfait_id INT NOT NULL, nom VARCHAR(100) NOT NULL, prix DOUBLE PRECISION NOT NULL, duree_jours INT NOT NULL, description VARCHAR(255) DEFAULT NULL, INDEX IDX_351268BB906D5F2C (forfait_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE abonnes (id INT AUTO_INCREMENT NOT NULL, forfait_id INT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, sexe VARCHAR(50) NOT NULL, date_naissance DATE NOT NULL, sport VARCHAR(255) NOT NULL, type_forfait VARCHAR(255) NOT NULL, remarques_sante LONGTEXT DEFAULT NULL, date_inscription DATE NOT NULL, status VARCHAR(50) NOT NULL, INDEX IDX_A6C50F9C906D5F2C (forfait_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `admin` (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, profile_image VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_880E0D76E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE forfait (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(150) NOT NULL, duree_mois INT NOT NULL, prix DOUBLE PRECISION NOT NULL, description VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('DROP TABLE machine (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, localisation VARCHAR(255) NOT NULL, udi VARCHAR(255) NOT NULL, date_achat DATETIME NOT NULL, frequence_entretiens INT NOT NULL, status VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE paiement (id INT AUTO_INCREMENT NOT NULL, abonne_id INT NOT NULL, date_paiement DATETIME NOT NULL, montant DOUBLE PRECISION NOT NULL, methode VARCHAR(50) NOT NULL, INDEX IDX_B1DC7A1EC325A696 (abonne_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('DROP TABLE panne (id INT AUTO_INCREMENT NOT NULL, receptionist_id INT NOT NULL, machine_id INT NOT NULL, date_panne DATETIME NOT NULL, description VARCHAR(255) NOT NULL, severite VARCHAR(255) NOT NULL, statut VARCHAR(255) NOT NULL, actions_necessaires LONGTEXT NOT NULL, date_resolution DATETIME DEFAULT NULL, INDEX IDX_3885B260BD690E33 (receptionist_id), INDEX IDX_3885B260F6B75B26 (machine_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE produit (id INT AUTO_INCREMENT NOT NULL, abonne_id INT NOT NULL, nom VARCHAR(100) NOT NULL, prix_achat DOUBLE PRECISION NOT NULL, prix_vente DOUBLE PRECISION NOT NULL, categorie VARCHAR(50) NOT NULL, description VARCHAR(255) DEFAULT NULL, INDEX IDX_29A5EC27C325A696 (abonne_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE receptionist (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_F168ACCFE7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE stock (id INT AUTO_INCREMENT NOT NULL, produit_id INT NOT NULL, nom VARCHAR(150) NOT NULL, categorie VARCHAR(100) NOT NULL, quantite INT NOT NULL, seuil INT NOT NULL, INDEX IDX_4B365660F347EFB (produit_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE abonnement ADD CONSTRAINT FK_351268BB906D5F2C FOREIGN KEY (forfait_id) REFERENCES forfait (id)');
        $this->addSql('ALTER TABLE abonnes ADD CONSTRAINT FK_A6C50F9C906D5F2C FOREIGN KEY (forfait_id) REFERENCES forfait (id)');
        $this->addSql('ALTER TABLE paiement ADD CONSTRAINT FK_B1DC7A1EC325A696 FOREIGN KEY (abonne_id) REFERENCES abonnes (id)');
        $this->addSql('ALTER TABLE panne ADD CONSTRAINT FK_3885B260BD690E33 FOREIGN KEY (receptionist_id) REFERENCES receptionist (id)');
        $this->addSql('ALTER TABLE panne ADD CONSTRAINT FK_3885B260F6B75B26 FOREIGN KEY (machine_id) REFERENCES machine (id)');
        $this->addSql('ALTER TABLE produit ADD CONSTRAINT FK_29A5EC27C325A696 FOREIGN KEY (abonne_id) REFERENCES abonnes (id)');
        $this->addSql('ALTER TABLE stock ADD CONSTRAINT FK_4B365660F347EFB FOREIGN KEY (produit_id) REFERENCES produit (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE abonnement DROP FOREIGN KEY FK_351268BB906D5F2C');
        $this->addSql('ALTER TABLE abonnes DROP FOREIGN KEY FK_A6C50F9C906D5F2C');
        $this->addSql('ALTER TABLE paiement DROP FOREIGN KEY FK_B1DC7A1EC325A696');
        $this->addSql('ALTER TABLE panne DROP FOREIGN KEY FK_3885B260BD690E33');
        $this->addSql('ALTER TABLE panne DROP FOREIGN KEY FK_3885B260F6B75B26');
        $this->addSql('ALTER TABLE produit DROP FOREIGN KEY FK_29A5EC27C325A696');
        $this->addSql('ALTER TABLE stock DROP FOREIGN KEY FK_4B365660F347EFB');
        $this->addSql('DROP TABLE abonnement');
        $this->addSql('DROP TABLE abonnes');
        $this->addSql('DROP TABLE `admin`');
        $this->addSql('DROP TABLE forfait');
        $this->addSql('DROP TABLE machine');
        $this->addSql('DROP TABLE paiement');
        $this->addSql('DROP TABLE panne');
        $this->addSql('DROP TABLE produit');
        $this->addSql('DROP TABLE receptionist');
        $this->addSql('DROP TABLE stock');
        $this->addSql('DROP TABLE messenger_messages');
        
    }
}
