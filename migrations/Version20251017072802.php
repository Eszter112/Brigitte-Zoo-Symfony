<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251017072802 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE adoptants ADD CONSTRAINT FK_C0B2B2F24DE7DC5C FOREIGN KEY (adresse_id) REFERENCES adresses (id)');
        $this->addSql('ALTER TABLE adoptants_animals ADD CONSTRAINT FK_56979FBB239D7CD4 FOREIGN KEY (adoptants_id) REFERENCES adoptants (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE adoptants_animals ADD CONSTRAINT FK_56979FBB132B9E58 FOREIGN KEY (animals_id) REFERENCES animals (id) ON DELETE CASCADE');
        $this->addSql('DROP INDEX id ON adresses');
        $this->addSql('ALTER TABLE adresses CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON allees');
        $this->addSql('ALTER TABLE allees CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE allees ADD CONSTRAINT FK_C0C219041B65292 FOREIGN KEY (employe_id) REFERENCES employes (id)');
        $this->addSql('DROP INDEX id ON animals');
        $this->addSql('ALTER TABLE animals CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD8F5EA509 FOREIGN KEY (classe_id) REFERENCES classes (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD9291498C FOREIGN KEY (ordre_id) REFERENCES ordres (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD97A77B84 FOREIGN KEY (famille_id) REFERENCES familles (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD2D191E7A FOREIGN KEY (espece_id) REFERENCES especes (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD87998E FOREIGN KEY (origine_id) REFERENCES origines (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DDCCD7E912 FOREIGN KEY (menu_id) REFERENCES menus (id)');
        $this->addSql('ALTER TABLE animals ADD CONSTRAINT FK_966C69DD5A70E5B7 FOREIGN KEY (cage_id) REFERENCES cages (id)');
        $this->addSql('ALTER TABLE animals_parents ADD CONSTRAINT FK_2B5E8B7D132B9E58 FOREIGN KEY (animals_id) REFERENCES animals (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE animals_parents ADD CONSTRAINT FK_2B5E8B7DB706B6D3 FOREIGN KEY (parents_id) REFERENCES parents (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE animals_enfants ADD CONSTRAINT FK_F5EC2CD4132B9E58 FOREIGN KEY (animals_id) REFERENCES animals (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE animals_enfants ADD CONSTRAINT FK_F5EC2CD4A586286C FOREIGN KEY (enfants_id) REFERENCES enfants (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE animals_employes ADD CONSTRAINT FK_2A4E4BA1132B9E58 FOREIGN KEY (animals_id) REFERENCES animals (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE animals_employes ADD CONSTRAINT FK_2A4E4BA1F971F91F FOREIGN KEY (employes_id) REFERENCES employes (id) ON DELETE CASCADE');
        $this->addSql('DROP INDEX id ON cages');
        $this->addSql('ALTER TABLE cages CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE cages ADD CONSTRAINT FK_73408278E6975D2 FOREIGN KEY (allee_id) REFERENCES allees (id)');
        $this->addSql('ALTER TABLE cages ADD CONSTRAINT FK_73408274477C5D8 FOREIGN KEY (fonctionnalite_id) REFERENCES fonctionnalites (id)');
        $this->addSql('DROP INDEX id ON carnet_maladies');
        $this->addSql('ALTER TABLE carnet_maladies CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE carnet_maladies ADD CONSTRAINT FK_62CCE9BCFA207516 FOREIGN KEY (carnet_id) REFERENCES carnets (id)');
        $this->addSql('ALTER TABLE carnet_maladies ADD CONSTRAINT FK_62CCE9BCB4B1C397 FOREIGN KEY (maladie_id) REFERENCES maladies (id)');
        $this->addSql('DROP INDEX id ON carnet_vaccins');
        $this->addSql('ALTER TABLE carnet_vaccins CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE carnet_vaccins ADD CONSTRAINT FK_E05334A2FA207516 FOREIGN KEY (carnet_id) REFERENCES carnets (id)');
        $this->addSql('ALTER TABLE carnet_vaccins ADD CONSTRAINT FK_E05334A29B14AC76 FOREIGN KEY (vaccin_id) REFERENCES vaccins (id)');
        $this->addSql('DROP INDEX id ON carnets');
        $this->addSql('ALTER TABLE carnets CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE carnets ADD CONSTRAINT FK_7032F3D98E962C16 FOREIGN KEY (animal_id) REFERENCES animals (id)');
        $this->addSql('DROP INDEX id ON classes');
        $this->addSql('ALTER TABLE classes CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON employes');
        $this->addSql('ALTER TABLE employes CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE employes ADD CONSTRAINT FK_A94BC0F014041B84 FOREIGN KEY (menus_id) REFERENCES menus (id)');
        $this->addSql('ALTER TABLE employes ADD CONSTRAINT FK_A94BC0F04DE7DC5C FOREIGN KEY (adresse_id) REFERENCES adresses (id)');
        $this->addSql('ALTER TABLE employes ADD CONSTRAINT FK_A94BC0F0A0905086 FOREIGN KEY (poste_id) REFERENCES postes (id)');
        $this->addSql('ALTER TABLE employes_cages ADD CONSTRAINT FK_EB37ACAAF971F91F FOREIGN KEY (employes_id) REFERENCES employes (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE employes_cages ADD CONSTRAINT FK_EB37ACAAB22EEBEF FOREIGN KEY (cages_id) REFERENCES cages (id) ON DELETE CASCADE');
        $this->addSql('DROP INDEX id ON enfants');
        $this->addSql('ALTER TABLE enfants CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON especes');
        $this->addSql('ALTER TABLE especes CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON familles');
        $this->addSql('ALTER TABLE familles CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON fonctionnalites');
        $this->addSql('ALTER TABLE fonctionnalites CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON maladies');
        $this->addSql('ALTER TABLE maladies CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON menus');
        $this->addSql('ALTER TABLE menus CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON ordres');
        $this->addSql('ALTER TABLE ordres CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON origines');
        $this->addSql('ALTER TABLE origines CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON parents');
        $this->addSql('ALTER TABLE parents CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('DROP INDEX id ON postes');
        $this->addSql('ALTER TABLE postes CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE vaccins DROP INDEX UNIQ_530925E08F5EA509, ADD INDEX IDX_530925E08F5EA509 (classe_id)');
        $this->addSql('DROP INDEX id ON vaccins');
        $this->addSql('ALTER TABLE vaccins CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE vaccins ADD CONSTRAINT FK_530925E08F5EA509 FOREIGN KEY (classe_id) REFERENCES classes (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE carnet_vaccins DROP FOREIGN KEY FK_E05334A2FA207516');
        $this->addSql('ALTER TABLE carnet_vaccins DROP FOREIGN KEY FK_E05334A29B14AC76');
        $this->addSql('ALTER TABLE carnet_vaccins CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON carnet_vaccins (id)');
        $this->addSql('ALTER TABLE fonctionnalites CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON fonctionnalites (id)');
        $this->addSql('ALTER TABLE adoptants_animals DROP FOREIGN KEY FK_56979FBB239D7CD4');
        $this->addSql('ALTER TABLE adoptants_animals DROP FOREIGN KEY FK_56979FBB132B9E58');
        $this->addSql('ALTER TABLE animals_employes DROP FOREIGN KEY FK_2A4E4BA1132B9E58');
        $this->addSql('ALTER TABLE animals_employes DROP FOREIGN KEY FK_2A4E4BA1F971F91F');
        $this->addSql('ALTER TABLE adoptants DROP FOREIGN KEY FK_C0B2B2F24DE7DC5C');
        $this->addSql('ALTER TABLE cages DROP FOREIGN KEY FK_73408278E6975D2');
        $this->addSql('ALTER TABLE cages DROP FOREIGN KEY FK_73408274477C5D8');
        $this->addSql('ALTER TABLE cages CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON cages (id)');
        $this->addSql('ALTER TABLE ordres CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON ordres (id)');
        $this->addSql('ALTER TABLE employes_cages DROP FOREIGN KEY FK_EB37ACAAF971F91F');
        $this->addSql('ALTER TABLE employes_cages DROP FOREIGN KEY FK_EB37ACAAB22EEBEF');
        $this->addSql('ALTER TABLE animals_enfants DROP FOREIGN KEY FK_F5EC2CD4132B9E58');
        $this->addSql('ALTER TABLE animals_enfants DROP FOREIGN KEY FK_F5EC2CD4A586286C');
        $this->addSql('ALTER TABLE parents CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON parents (id)');
        $this->addSql('ALTER TABLE especes CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON especes (id)');
        $this->addSql('ALTER TABLE carnets DROP FOREIGN KEY FK_7032F3D98E962C16');
        $this->addSql('ALTER TABLE carnets CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON carnets (id)');
        $this->addSql('ALTER TABLE classes CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON classes (id)');
        $this->addSql('ALTER TABLE familles CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON familles (id)');
        $this->addSql('ALTER TABLE vaccins DROP INDEX IDX_530925E08F5EA509, ADD UNIQUE INDEX UNIQ_530925E08F5EA509 (classe_id)');
        $this->addSql('ALTER TABLE vaccins DROP FOREIGN KEY FK_530925E08F5EA509');
        $this->addSql('ALTER TABLE vaccins CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON vaccins (id)');
        $this->addSql('ALTER TABLE adresses CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON adresses (id)');
        $this->addSql('ALTER TABLE employes DROP FOREIGN KEY FK_A94BC0F014041B84');
        $this->addSql('ALTER TABLE employes DROP FOREIGN KEY FK_A94BC0F04DE7DC5C');
        $this->addSql('ALTER TABLE employes DROP FOREIGN KEY FK_A94BC0F0A0905086');
        $this->addSql('ALTER TABLE employes CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON employes (id)');
        $this->addSql('ALTER TABLE menus CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON menus (id)');
        $this->addSql('ALTER TABLE postes CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON postes (id)');
        $this->addSql('ALTER TABLE carnet_maladies DROP FOREIGN KEY FK_62CCE9BCFA207516');
        $this->addSql('ALTER TABLE carnet_maladies DROP FOREIGN KEY FK_62CCE9BCB4B1C397');
        $this->addSql('ALTER TABLE carnet_maladies CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON carnet_maladies (id)');
        $this->addSql('ALTER TABLE animals_parents DROP FOREIGN KEY FK_2B5E8B7D132B9E58');
        $this->addSql('ALTER TABLE animals_parents DROP FOREIGN KEY FK_2B5E8B7DB706B6D3');
        $this->addSql('ALTER TABLE maladies CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON maladies (id)');
        $this->addSql('ALTER TABLE origines CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON origines (id)');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD8F5EA509');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD9291498C');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD97A77B84');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD2D191E7A');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD87998E');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DDCCD7E912');
        $this->addSql('ALTER TABLE animals DROP FOREIGN KEY FK_966C69DD5A70E5B7');
        $this->addSql('ALTER TABLE animals CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON animals (id)');
        $this->addSql('ALTER TABLE allees DROP FOREIGN KEY FK_C0C219041B65292');
        $this->addSql('ALTER TABLE allees CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON allees (id)');
        $this->addSql('ALTER TABLE enfants CHANGE id id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX id ON enfants (id)');
    }
}
