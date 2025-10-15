<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251015192203 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adoptants (id SERIAL NOT NULL, adresse_id INT NOT NULL, nom VARCHAR(50) NOT NULL, prenom VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_C0B2B2F24DE7DC5C ON adoptants (adresse_id)');
        $this->addSql('CREATE TABLE adoptants_animals (adoptants_id INT NOT NULL, animals_id INT NOT NULL, PRIMARY KEY(adoptants_id, animals_id))');
        $this->addSql('CREATE INDEX IDX_56979FBB239D7CD4 ON adoptants_animals (adoptants_id)');
        $this->addSql('CREATE INDEX IDX_56979FBB132B9E58 ON adoptants_animals (animals_id)');
        $this->addSql('CREATE TABLE adresses (id SERIAL NOT NULL, rue_et_numero VARCHAR(100) DEFAULT NULL, ville VARCHAR(50) NOT NULL, code_postal VARCHAR(25) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE allees (id SERIAL NOT NULL, employe_id INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_C0C219041B65292 ON allees (employe_id)');
        $this->addSql('CREATE TABLE animals (id SERIAL NOT NULL, classe_id INT NOT NULL, ordre_id INT NOT NULL, famille_id INT NOT NULL, espece_id INT NOT NULL, origine_id INT DEFAULT NULL, menu_id INT NOT NULL, cage_id INT NOT NULL, nom VARCHAR(100) NOT NULL, race VARCHAR(50) NOT NULL, sexe VARCHAR(255) NOT NULL, date_naissance TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, date_arrivee TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, domestique BOOLEAN DEFAULT false NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_966C69DD8F5EA509 ON animals (classe_id)');
        $this->addSql('CREATE INDEX IDX_966C69DD9291498C ON animals (ordre_id)');
        $this->addSql('CREATE INDEX IDX_966C69DD97A77B84 ON animals (famille_id)');
        $this->addSql('CREATE INDEX IDX_966C69DD2D191E7A ON animals (espece_id)');
        $this->addSql('CREATE INDEX IDX_966C69DD87998E ON animals (origine_id)');
        $this->addSql('CREATE INDEX IDX_966C69DDCCD7E912 ON animals (menu_id)');
        $this->addSql('CREATE INDEX IDX_966C69DD5A70E5B7 ON animals (cage_id)');
        $this->addSql('CREATE TABLE animals_parents (animals_id INT NOT NULL, parents_id INT NOT NULL, PRIMARY KEY(animals_id, parents_id))');
        $this->addSql('CREATE INDEX IDX_2B5E8B7D132B9E58 ON animals_parents (animals_id)');
        $this->addSql('CREATE INDEX IDX_2B5E8B7DB706B6D3 ON animals_parents (parents_id)');
        $this->addSql('CREATE TABLE animals_enfants (animals_id INT NOT NULL, enfants_id INT NOT NULL, PRIMARY KEY(animals_id, enfants_id))');
        $this->addSql('CREATE INDEX IDX_F5EC2CD4132B9E58 ON animals_enfants (animals_id)');
        $this->addSql('CREATE INDEX IDX_F5EC2CD4A586286C ON animals_enfants (enfants_id)');
        $this->addSql('CREATE TABLE animals_employes (animals_id INT NOT NULL, employes_id INT NOT NULL, PRIMARY KEY(animals_id, employes_id))');
        $this->addSql('CREATE INDEX IDX_2A4E4BA1132B9E58 ON animals_employes (animals_id)');
        $this->addSql('CREATE INDEX IDX_2A4E4BA1F971F91F ON animals_employes (employes_id)');
        $this->addSql('CREATE TABLE cages (id SERIAL NOT NULL, allee_id INT NOT NULL, fonctionnalite_id INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_73408278E6975D2 ON cages (allee_id)');
        $this->addSql('CREATE INDEX IDX_73408274477C5D8 ON cages (fonctionnalite_id)');
        $this->addSql('CREATE TABLE carnet_maladies (id SERIAL NOT NULL, carnet_id INT NOT NULL, maladie_id INT NOT NULL, date_contraction DATE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_62CCE9BCFA207516 ON carnet_maladies (carnet_id)');
        $this->addSql('CREATE INDEX IDX_62CCE9BCB4B1C397 ON carnet_maladies (maladie_id)');
        $this->addSql('CREATE TABLE carnet_vaccins (id SERIAL NOT NULL, carnet_id INT NOT NULL, vaccin_id INT NOT NULL, date_vaccination DATE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_E05334A2FA207516 ON carnet_vaccins (carnet_id)');
        $this->addSql('CREATE INDEX IDX_E05334A29B14AC76 ON carnet_vaccins (vaccin_id)');
        $this->addSql('CREATE TABLE carnets (id SERIAL NOT NULL, animal_id INT NOT NULL, prochaine_vaccination DATE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_7032F3D98E962C16 ON carnets (animal_id)');
        $this->addSql('CREATE TABLE classes (id SERIAL NOT NULL, nom VARCHAR(50) NOT NULL, adobtable BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_2ED7EC56C6E55B5 ON classes (nom)');
        $this->addSql('CREATE TABLE employes (id SERIAL NOT NULL, menus_id INT NOT NULL, adresse_id INT NOT NULL, poste_id INT NOT NULL, nom VARCHAR(50) NOT NULL, prenom VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_A94BC0F014041B84 ON employes (menus_id)');
        $this->addSql('CREATE INDEX IDX_A94BC0F04DE7DC5C ON employes (adresse_id)');
        $this->addSql('CREATE INDEX IDX_A94BC0F0A0905086 ON employes (poste_id)');
        $this->addSql('CREATE TABLE employes_cages (employes_id INT NOT NULL, cages_id INT NOT NULL, PRIMARY KEY(employes_id, cages_id))');
        $this->addSql('CREATE INDEX IDX_EB37ACAAF971F91F ON employes_cages (employes_id)');
        $this->addSql('CREATE INDEX IDX_EB37ACAAB22EEBEF ON employes_cages (cages_id)');
        $this->addSql('CREATE TABLE enfants (id SERIAL NOT NULL, nom VARCHAR(100) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_23E2BAC36C6E55B5 ON enfants (nom)');
        $this->addSql('CREATE TABLE especes (id SERIAL NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A769EEB06C6E55B5 ON especes (nom)');
        $this->addSql('CREATE TABLE familles (id SERIAL NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9F94FD276C6E55B5 ON familles (nom)');
        $this->addSql('CREATE TABLE fonctionnalites (id SERIAL NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_638685626C6E55B5 ON fonctionnalites (nom)');
        $this->addSql('CREATE TABLE maladies (id SERIAL NOT NULL, nom VARCHAR(100) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_FAAD93116C6E55B5 ON maladies (nom)');
        $this->addSql('CREATE TABLE menus (id SERIAL NOT NULL, viande INT DEFAULT 0 NOT NULL, legume INT DEFAULT 0 NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE ordres (id SERIAL NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F9C5CC8D6C6E55B5 ON ordres (nom)');
        $this->addSql('CREATE TABLE origines (id SERIAL NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_C616B8746C6E55B5 ON origines (nom)');
        $this->addSql('CREATE TABLE parents (id SERIAL NOT NULL, nom VARCHAR(100) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_FD501D6A6C6E55B5 ON parents (nom)');
        $this->addSql('CREATE TABLE postes (id SERIAL NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5A763C646C6E55B5 ON postes (nom)');
        $this->addSql('CREATE TABLE vaccins (id SERIAL NOT NULL, classe_id INT NOT NULL, nom VARCHAR(100) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_530925E06C6E55B5 ON vaccins (nom)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_530925E08F5EA509 ON vaccins (classe_id)');
        $this->addSql('CREATE TABLE messenger_messages (id BIGSERIAL NOT NULL, body TEXT NOT NULL, headers TEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, available_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, delivered_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
        $this->addSql('COMMENT ON COLUMN messenger_messages.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN messenger_messages.available_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN messenger_messages.delivered_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE OR REPLACE FUNCTION notify_messenger_messages() RETURNS TRIGGER AS $$
            BEGIN
                PERFORM pg_notify(\'messenger_messages\', NEW.queue_name::text);
                RETURN NEW;
            END;
        $$ LANGUAGE plpgsql;');
        $this->addSql('DROP TRIGGER IF EXISTS notify_trigger ON messenger_messages;');
        $this->addSql('CREATE TRIGGER notify_trigger AFTER INSERT OR UPDATE ON messenger_messages FOR EACH ROW EXECUTE PROCEDURE notify_messenger_messages();');
        $this->addSql('ALTER TABLE adoptants ADD CONSTRAINT FK_C0B2B2F24DE7DC5C FOREIGN KEY (adresse_id) REFERENCES adresses (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE adoptants_animals ADD CONSTRAINT FK_56979FBB239D7CD4 FOREIGN KEY (adoptants_id) REFERENCES adoptants (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE adoptants_animals ADD CONSTRAINT FK_56979FBB132B9E58 FOREIGN KEY (animals_id) REFERENCES animals (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE allees ADD CONSTRAINT FK_C0C219041B65292 FOREIGN KEY (employe_id) REFERENCES employes (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD8F5EA509 FOREIGN KEY (classe_id) REFERENCES classes (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD9291498C FOREIGN KEY (ordre_id) REFERENCES ordres (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD97A77B84 FOREIGN KEY (famille_id) REFERENCES familles (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD2D191E7A FOREIGN KEY (espece_id) REFERENCES especes (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD87998E FOREIGN KEY (origine_id) REFERENCES origines (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DDCCD7E912 FOREIGN KEY (menu_id) REFERENCES menus (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD5A70E5B7 FOREIGN KEY (cage_id) REFERENCES cages (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals_parents ADD CONSTRAINT FK_2B5E8B7D132B9E58 FOREIGN KEY (animals_id) REFERENCES animals (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals_parents ADD CONSTRAINT FK_2B5E8B7DB706B6D3 FOREIGN KEY (parents_id) REFERENCES parents (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals_enfants ADD CONSTRAINT FK_F5EC2CD4132B9E58 FOREIGN KEY (animals_id) REFERENCES animals (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals_enfants ADD CONSTRAINT FK_F5EC2CD4A586286C FOREIGN KEY (enfants_id) REFERENCES enfants (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals_employes ADD CONSTRAINT FK_2A4E4BA1132B9E58 FOREIGN KEY (animals_id) REFERENCES animals (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE animals_employes ADD CONSTRAINT FK_2A4E4BA1F971F91F FOREIGN KEY (employes_id) REFERENCES employes (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE cages ADD CONSTRAINT FK_73408278E6975D2 FOREIGN KEY (allee_id) REFERENCES allees (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE cages ADD CONSTRAINT FK_73408274477C5D8 FOREIGN KEY (fonctionnalite_id) REFERENCES fonctionnalites (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE carnet_maladies ADD CONSTRAINT FK_62CCE9BCFA207516 FOREIGN KEY (carnet_id) REFERENCES carnets (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE carnet_maladies ADD CONSTRAINT FK_62CCE9BCB4B1C397 FOREIGN KEY (maladie_id) REFERENCES maladies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE carnet_vaccins ADD CONSTRAINT FK_E05334A2FA207516 FOREIGN KEY (carnet_id) REFERENCES carnets (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE carnet_vaccins ADD CONSTRAINT FK_E05334A29B14AC76 FOREIGN KEY (vaccin_id) REFERENCES vaccins (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE carnets ADD CONSTRAINT FK_7032F3D98E962C16 FOREIGN KEY (animal_id) REFERENCES animals (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE employes ADD CONSTRAINT FK_A94BC0F014041B84 FOREIGN KEY (menus_id) REFERENCES menus (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE employes ADD CONSTRAINT FK_A94BC0F04DE7DC5C FOREIGN KEY (adresse_id) REFERENCES adresses (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE employes ADD CONSTRAINT FK_A94BC0F0A0905086 FOREIGN KEY (poste_id) REFERENCES postes (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE employes_cages ADD CONSTRAINT FK_EB37ACAAF971F91F FOREIGN KEY (employes_id) REFERENCES employes (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE employes_cages ADD CONSTRAINT FK_EB37ACAAB22EEBEF FOREIGN KEY (cages_id) REFERENCES cages (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE vaccins ADD CONSTRAINT FK_530925E08F5EA509 FOREIGN KEY (classe_id) REFERENCES classes (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE adoptants DROP CONSTRAINT FK_C0B2B2F24DE7DC5C');
        $this->addSql('ALTER TABLE adoptants_animals DROP CONSTRAINT FK_56979FBB239D7CD4');
        $this->addSql('ALTER TABLE adoptants_animals DROP CONSTRAINT FK_56979FBB132B9E58');
        $this->addSql('ALTER TABLE allees DROP CONSTRAINT FK_C0C219041B65292');
        $this->addSql('ALTER TABLE animals DROP CONSTRAINT FK_966C69DD8F5EA509');
        $this->addSql('ALTER TABLE animals DROP CONSTRAINT FK_966C69DD9291498C');
        $this->addSql('ALTER TABLE animals DROP CONSTRAINT FK_966C69DD97A77B84');
        $this->addSql('ALTER TABLE animals DROP CONSTRAINT FK_966C69DD2D191E7A');
        $this->addSql('ALTER TABLE animals DROP CONSTRAINT FK_966C69DD87998E');
        $this->addSql('ALTER TABLE animals DROP CONSTRAINT FK_966C69DDCCD7E912');
        $this->addSql('ALTER TABLE animals DROP CONSTRAINT FK_966C69DD5A70E5B7');
        $this->addSql('ALTER TABLE animals_parents DROP CONSTRAINT FK_2B5E8B7D132B9E58');
        $this->addSql('ALTER TABLE animals_parents DROP CONSTRAINT FK_2B5E8B7DB706B6D3');
        $this->addSql('ALTER TABLE animals_enfants DROP CONSTRAINT FK_F5EC2CD4132B9E58');
        $this->addSql('ALTER TABLE animals_enfants DROP CONSTRAINT FK_F5EC2CD4A586286C');
        $this->addSql('ALTER TABLE animals_employes DROP CONSTRAINT FK_2A4E4BA1132B9E58');
        $this->addSql('ALTER TABLE animals_employes DROP CONSTRAINT FK_2A4E4BA1F971F91F');
        $this->addSql('ALTER TABLE cages DROP CONSTRAINT FK_73408278E6975D2');
        $this->addSql('ALTER TABLE cages DROP CONSTRAINT FK_73408274477C5D8');
        $this->addSql('ALTER TABLE carnet_maladies DROP CONSTRAINT FK_62CCE9BCFA207516');
        $this->addSql('ALTER TABLE carnet_maladies DROP CONSTRAINT FK_62CCE9BCB4B1C397');
        $this->addSql('ALTER TABLE carnet_vaccins DROP CONSTRAINT FK_E05334A2FA207516');
        $this->addSql('ALTER TABLE carnet_vaccins DROP CONSTRAINT FK_E05334A29B14AC76');
        $this->addSql('ALTER TABLE carnets DROP CONSTRAINT FK_7032F3D98E962C16');
        $this->addSql('ALTER TABLE employes DROP CONSTRAINT FK_A94BC0F014041B84');
        $this->addSql('ALTER TABLE employes DROP CONSTRAINT FK_A94BC0F04DE7DC5C');
        $this->addSql('ALTER TABLE employes DROP CONSTRAINT FK_A94BC0F0A0905086');
        $this->addSql('ALTER TABLE employes_cages DROP CONSTRAINT FK_EB37ACAAF971F91F');
        $this->addSql('ALTER TABLE employes_cages DROP CONSTRAINT FK_EB37ACAAB22EEBEF');
        $this->addSql('ALTER TABLE vaccins DROP CONSTRAINT FK_530925E08F5EA509');
        $this->addSql('DROP TABLE adoptants');
        $this->addSql('DROP TABLE adoptants_animals');
        $this->addSql('DROP TABLE adresses');
        $this->addSql('DROP TABLE allees');
        $this->addSql('DROP TABLE animals');
        $this->addSql('DROP TABLE animals_parents');
        $this->addSql('DROP TABLE animals_enfants');
        $this->addSql('DROP TABLE animals_employes');
        $this->addSql('DROP TABLE cages');
        $this->addSql('DROP TABLE carnet_maladies');
        $this->addSql('DROP TABLE carnet_vaccins');
        $this->addSql('DROP TABLE carnets');
        $this->addSql('DROP TABLE classes');
        $this->addSql('DROP TABLE employes');
        $this->addSql('DROP TABLE employes_cages');
        $this->addSql('DROP TABLE enfants');
        $this->addSql('DROP TABLE especes');
        $this->addSql('DROP TABLE familles');
        $this->addSql('DROP TABLE fonctionnalites');
        $this->addSql('DROP TABLE maladies');
        $this->addSql('DROP TABLE menus');
        $this->addSql('DROP TABLE ordres');
        $this->addSql('DROP TABLE origines');
        $this->addSql('DROP TABLE parents');
        $this->addSql('DROP TABLE postes');
        $this->addSql('DROP TABLE vaccins');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
