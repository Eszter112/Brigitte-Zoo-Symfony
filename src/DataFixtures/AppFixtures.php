<?php

namespace App\DataFixtures;

use App\Entity\Adoptants;
use App\Entity\Adresses;
use App\Entity\Allees;
use App\Entity\Animals;
use App\Entity\Cages;
use App\Entity\Carnets;
use App\Entity\CarnetMaladies;
use App\Entity\CarnetVaccins;
use App\Entity\Classes;
use App\Entity\Employes;
use App\Entity\Enfants;
use App\Entity\Especes;
use App\Entity\Familles;
use App\Entity\Fonctionnalites;
use App\Entity\Maladies;
use App\Entity\Menus;
use App\Entity\Ordres;
use App\Entity\Origines;
use App\Entity\Parents;
use App\Entity\Postes;
use App\Entity\Vaccins;
use App\Enum\Sexe;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 1. Classes d'animaux
        $mammiferes = new Classes();
        $mammiferes->setNom('Mammifères')
            ->setAdobtable(true);
        $manager->persist($mammiferes);

        $oiseaux = new Classes();
        $oiseaux->setNom('Oiseaux')
            ->setAdobtable(true);
        $manager->persist($oiseaux);

        $reptiles = new Classes();
        $reptiles->setNom('Reptiles')
            ->setAdobtable(false);
        $manager->persist($reptiles);

        $poissons = new Classes();
        $poissons->setNom('Poissons')
            ->setAdobtable(false);
        $manager->persist($poissons);

        // 2. Ordres
        $carnivores = new Ordres();
        $carnivores->setNom('Carnivores');
        $manager->persist($carnivores);

        $herbivores = new Ordres();
        $herbivores->setNom('Herbivores');
        $manager->persist($herbivores);

        $primates = new Ordres();
        $primates->setNom('Primates');
        $manager->persist($primates);

        $rongeurs = new Ordres();
        $rongeurs->setNom('Rongeurs');
        $manager->persist($rongeurs);

        $passeriformes = new Ordres();
        $passeriformes->setNom('Passériformes');
        $manager->persist($passeriformes);

        // 3. Familles
        $felides = new Familles();
        $felides->setNom('Félidés');
        $manager->persist($felides);

        $canides = new Familles();
        $canides->setNom('Canidés');
        $manager->persist($canides);

        $ursides = new Familles();
        $ursides->setNom('Ursidés');
        $manager->persist($ursides);

        $elephantides = new Familles();
        $elephantides->setNom('Éléphantidés');
        $manager->persist($elephantides);

        $hominides = new Familles();
        $hominides->setNom('Hominidés');
        $manager->persist($hominides);

        $psittacides = new Familles();
        $psittacides->setNom('Psittacidés');
        $manager->persist($psittacides);

        // 4. Espèces
        $lion = new Especes();
        $lion->setNom('Lion');
        $manager->persist($lion);

        $tigre = new Especes();
        $tigre->setNom('Tigre');
        $manager->persist($tigre);

        $elephant = new Especes();
        $elephant->setNom('Éléphant d\'Afrique');
        $manager->persist($elephant);

        $gorille = new Especes();
        $gorille->setNom('Gorille');
        $manager->persist($gorille);

        $panda = new Especes();
        $panda->setNom('Panda Géant');
        $manager->persist($panda);

        $perroquet = new Especes();
        $perroquet->setNom('Perroquet Ara');
        $manager->persist($perroquet);

        $leopard = new Especes();
        $leopard->setNom('Léopard');
        $manager->persist($leopard);

        $zebre = new Especes();
        $zebre->setNom('Zèbre');
        $manager->persist($zebre);

        // 5. Origines
        $afrique = new Origines();
        $afrique->setNom('Afrique');
        $manager->persist($afrique);

        $asie = new Origines();
        $asie->setNom('Asie');
        $manager->persist($asie);

        $amerique = new Origines();
        $amerique->setNom('Amérique');
        $manager->persist($amerique);

        $europe = new Origines();
        $europe->setNom('Europe');
        $manager->persist($europe);

        $oceanie = new Origines();
        $oceanie->setNom('Océanie');
        $manager->persist($oceanie);

        // 6. Menus
        $menuCarnivore = new Menus();
        $menuCarnivore->setViande(5)
            ->setLegume(0);
        $manager->persist($menuCarnivore);

        $menuHerbivore = new Menus();
        $menuHerbivore->setViande(0)
            ->setLegume(10);
        $manager->persist($menuHerbivore);

        $menuOmnivore = new Menus();
        $menuOmnivore->setViande(2)
            ->setLegume(5);
        $manager->persist($menuOmnivore);

        $menuFrugivore = new Menus();
        $menuFrugivore->setViande(0)
            ->setLegume(3);
        $manager->persist($menuFrugivore);

        // 7. Fonctionnalités des cages
        $aquarium = new Fonctionnalites();
        $aquarium->setNom('Aquarium');
        $manager->persist($aquarium);

        $terrarium = new Fonctionnalites();
        $terrarium->setNom('Terrarium');
        $manager->persist($terrarium);

        $cageStandard = new Fonctionnalites();
        $cageStandard->setNom('Cage standard');
        $manager->persist($cageStandard);

        $enclosExterieur = new Fonctionnalites();
        $enclosExterieur->setNom('Enclos extérieur');
        $manager->persist($enclosExterieur);

        $voliere = new Fonctionnalites();
        $voliere->setNom('Volière');
        $manager->persist($voliere);

        // 8. Postes
        $soigneur = new Postes();
        $soigneur->setNom('Soigneur animalier');
        $manager->persist($soigneur);

        $veterinaire = new Postes();
        $veterinaire->setNom('Vétérinaire');
        $manager->persist($veterinaire);

        $directeur = new Postes();
        $directeur->setNom('Directeur');
        $manager->persist($directeur);

        $entretien = new Postes();
        $entretien->setNom('Agent d\'entretien');
        $manager->persist($entretien);

        // 9. Adresses
        $adresse1 = new Adresses();
        $adresse1->setRueEtNumero('15 Rue des Lilas')
            ->setVille('Paris')
            ->setCodePostal('75015');
        $manager->persist($adresse1);

        $adresse2 = new Adresses();
        $adresse2->setRueEtNumero('42 Avenue Victor Hugo')
            ->setVille('Lyon')
            ->setCodePostal('69003');
        $manager->persist($adresse2);

        $adresse3 = new Adresses();
        $adresse3->setRueEtNumero('8 Boulevard de la République')
            ->setVille('Marseille')
            ->setCodePostal('13001');
        $manager->persist($adresse3);

        $adresse4 = new Adresses();
        $adresse4->setRueEtNumero('23 Rue du Parc')
            ->setVille('Toulouse')
            ->setCodePostal('31000');
        $manager->persist($adresse4);

        $adresse5 = new Adresses();
        $adresse5->setRueEtNumero('56 Avenue des Champs')
            ->setVille('Bordeaux')
            ->setCodePostal('33000');
        $manager->persist($adresse5);

        $adresse6 = new Adresses();
        $adresse6->setRueEtNumero('91 Rue de la Liberté')
            ->setVille('Nice')
            ->setCodePostal('06000');
        $manager->persist($adresse6);

        $adresse7 = new Adresses();
        $adresse7->setRueEtNumero('34 Place de la Mairie')
            ->setVille('Nantes')
            ->setCodePostal('44000');
        $manager->persist($adresse7);

        // 10. Employés
        $employe1 = new Employes();
        $employe1->setNom('Dupont')
            ->setPrenom('Jean')
            ->setAdresse($adresse1)
            ->setPoste($soigneur)
            ->setMenus($menuCarnivore);
        $manager->persist($employe1);

        $employe2 = new Employes();
        $employe2->setNom('Martin')
            ->setPrenom('Sophie')
            ->setAdresse($adresse2)
            ->setPoste($veterinaire)
            ->setMenus($menuHerbivore);
        $manager->persist($employe2);

        $employe3 = new Employes();
        $employe3->setNom('Bernard')
            ->setPrenom('Marc')
            ->setAdresse($adresse3)
            ->setPoste($soigneur)
            ->setMenus($menuOmnivore);
        $manager->persist($employe3);

        $employe4 = new Employes();
        $employe4->setNom('Petit')
            ->setPrenom('Marie')
            ->setAdresse($adresse4)
            ->setPoste($directeur)
            ->setMenus($menuCarnivore);
        $manager->persist($employe4);

        $employe5 = new Employes();
        $employe5->setNom('Moreau')
            ->setPrenom('Pierre')
            ->setAdresse($adresse7)
            ->setPoste($entretien)
            ->setMenus($menuOmnivore);
        $manager->persist($employe5);

        // 11. Allées
        $allee1 = new Allees();
        $allee1->setEmploye($employe1);
        $manager->persist($allee1);

        $allee2 = new Allees();
        $allee2->setEmploye($employe2);
        $manager->persist($allee2);

        $allee3 = new Allees();
        $allee3->setEmploye($employe3);
        $manager->persist($allee3);

        $allee4 = new Allees();
        $allee4->setEmploye($employe5);
        $manager->persist($allee4);

        // 12. Cages
        $cage1 = new Cages();
        $cage1->setAllee($allee1)
            ->setFonctionnalite($enclosExterieur);
        $manager->persist($cage1);

        $cage2 = new Cages();
        $cage2->setAllee($allee1)
            ->setFonctionnalite($enclosExterieur);
        $manager->persist($cage2);

        $cage3 = new Cages();
        $cage3->setAllee($allee2)
            ->setFonctionnalite($cageStandard);
        $manager->persist($cage3);

        $cage4 = new Cages();
        $cage4->setAllee($allee3)
            ->setFonctionnalite($enclosExterieur);
        $manager->persist($cage4);

        $cage5 = new Cages();
        $cage5->setAllee($allee3)
            ->setFonctionnalite($cageStandard);
        $manager->persist($cage5);

        $cage6 = new Cages();
        $cage6->setAllee($allee4)
            ->setFonctionnalite($voliere);
        $manager->persist($cage6);

        $cage7 = new Cages();
        $cage7->setAllee($allee2)
            ->setFonctionnalite($enclosExterieur);
        $manager->persist($cage7);

        // 13. Vaccins (sans contrainte unique maintenant)
        $vaccinRage = new Vaccins();
        $vaccinRage->setNom('Vaccin contre la rage')
            ->setClasse($mammiferes);
        $manager->persist($vaccinRage);

        $vaccinPeste = new Vaccins();
        $vaccinPeste->setNom('Vaccin contre la peste')
            ->setClasse($mammiferes);
        $manager->persist($vaccinPeste);

        $vaccinGrippe = new Vaccins();
        $vaccinGrippe->setNom('Vaccin contre la grippe aviaire')
            ->setClasse($oiseaux);
        $manager->persist($vaccinGrippe);

        $vaccinPolyvalent = new Vaccins();
        $vaccinPolyvalent->setNom('Vaccin polyvalent mammifères')
            ->setClasse($mammiferes);
        $manager->persist($vaccinPolyvalent);

        // 14. Maladies
        $grippe = new Maladies();
        $grippe->setNom('Grippe aviaire');
        $manager->persist($grippe);

        $parasites = new Maladies();
        $parasites->setNom('Parasites intestinaux');
        $manager->persist($parasites);

        $dermatite = new Maladies();
        $dermatite->setNom('Dermatite');
        $manager->persist($dermatite);

        $arthrite = new Maladies();
        $arthrite->setNom('Arthrite');
        $manager->persist($arthrite);

        // 15. Parents (pour généalogie)
        $parentSimba = new Parents();
        $parentSimba->setNom('Mufasa');
        $manager->persist($parentSimba);

        $parentNala = new Parents();
        $parentNala->setNom('Sarabi');
        $manager->persist($parentNala);

        $parentShere = new Parents();
        $parentShere->setNom('Raja');
        $manager->persist($parentShere);

        $parentDumbo = new Parents();
        $parentDumbo->setNom('Jumbo');
        $manager->persist($parentDumbo);

        // 16. Enfants (pour généalogie)
        $enfantLion1 = new Enfants();
        $enfantLion1->setNom('Kiara');
        $manager->persist($enfantLion1);

        $enfantLion2 = new Enfants();
        $enfantLion2->setNom('Kion');
        $manager->persist($enfantLion2);

        $enfantTigre = new Enfants();
        $enfantTigre->setNom('Rajah Jr');
        $manager->persist($enfantTigre);

        // 17. Adoptants
        $adoptant1 = new Adoptants();
        $adoptant1->setNom('Dubois')
            ->setPrenom('Claire')
            ->setAdresse($adresse5);
        $manager->persist($adoptant1);

        $adoptant2 = new Adoptants();
        $adoptant2->setNom('Lefebvre')
            ->setPrenom('Thomas')
            ->setAdresse($adresse6);
        $manager->persist($adoptant2);

        $adoptant3 = new Adoptants();
        $adoptant3->setNom('Rousseau')
            ->setPrenom('Emma')
            ->setAdresse($adresse7);
        $manager->persist($adoptant3);

        // 18. Animaux
        $simba = new Animals();
        $simba->setNom('Simba')
            ->setRace('Lion d\'Afrique')
            ->setSexe(Sexe::M)
            ->setDateNaissance(new \DateTime('2018-05-15'))
            ->setDateArrivee(new \DateTime('2019-03-20'))
            ->setDomestique(false)
            ->setClasse($mammiferes)
            ->setOrdre($carnivores)
            ->setFamille($felides)
            ->setEspece($lion)
            ->setOrigine($afrique)
            ->setMenu($menuCarnivore)
            ->setCage($cage1);
        $manager->persist($simba);

        $nala = new Animals();
        $nala->setNom('Nala')
            ->setRace('Lionne d\'Afrique')
            ->setSexe(Sexe::F)
            ->setDateNaissance(new \DateTime('2019-07-10'))
            ->setDateArrivee(new \DateTime('2020-01-15'))
            ->setDomestique(false)
            ->setClasse($mammiferes)
            ->setOrdre($carnivores)
            ->setFamille($felides)
            ->setEspece($lion)
            ->setOrigine($afrique)
            ->setMenu($menuCarnivore)
            ->setCage($cage1);
        $manager->persist($nala);

        $shere = new Animals();
        $shere->setNom('Shere Khan')
            ->setRace('Tigre du Bengale')
            ->setSexe(Sexe::M)
            ->setDateNaissance(new \DateTime('2017-03-22'))
            ->setDateArrivee(new \DateTime('2018-06-10'))
            ->setDomestique(false)
            ->setClasse($mammiferes)
            ->setOrdre($carnivores)
            ->setFamille($felides)
            ->setEspece($tigre)
            ->setOrigine($asie)
            ->setMenu($menuCarnivore)
            ->setCage($cage2);
        $manager->persist($shere);

        $dumbo = new Animals();
        $dumbo->setNom('Dumbo')
            ->setRace('Éléphant de savane')
            ->setSexe(Sexe::M)
            ->setDateNaissance(new \DateTime('2015-08-05'))
            ->setDateArrivee(new \DateTime('2016-09-12'))
            ->setDomestique(false)
            ->setClasse($mammiferes)
            ->setOrdre($herbivores)
            ->setFamille($elephantides)
            ->setEspece($elephant)
            ->setOrigine($afrique)
            ->setMenu($menuHerbivore)
            ->setCage($cage4);
        $manager->persist($dumbo);

        $koko = new Animals();
        $koko->setNom('Koko')
            ->setRace('Gorille des montagnes')
            ->setSexe(Sexe::F)
            ->setDateNaissance(new \DateTime('2016-11-20'))
            ->setDateArrivee(new \DateTime('2017-05-30'))
            ->setDomestique(false)
            ->setClasse($mammiferes)
            ->setOrdre($primates)
            ->setFamille($hominides)
            ->setEspece($gorille)
            ->setOrigine($afrique)
            ->setMenu($menuOmnivore)
            ->setCage($cage3);
        $manager->persist($koko);

        $baloo = new Animals();
        $baloo->setNom('Baloo')
            ->setRace('Panda Géant')
            ->setSexe(Sexe::M)
            ->setDateNaissance(new \DateTime('2014-02-14'))
            ->setDateArrivee(new \DateTime('2015-07-08'))
            ->setDomestique(false)
            ->setClasse($mammiferes)
            ->setOrdre($carnivores)
            ->setFamille($ursides)
            ->setEspece($panda)
            ->setOrigine($asie)
            ->setMenu($menuHerbivore)
            ->setCage($cage5);
        $manager->persist($baloo);

        $rio = new Animals();
        $rio->setNom('Rio')
            ->setRace('Ara bleu et jaune')
            ->setSexe(Sexe::M)
            ->setDateNaissance(new \DateTime('2020-03-10'))
            ->setDateArrivee(new \DateTime('2020-08-15'))
            ->setDomestique(true)
            ->setClasse($oiseaux)
            ->setOrdre($passeriformes)
            ->setFamille($psittacides)
            ->setEspece($perroquet)
            ->setOrigine($amerique)
            ->setMenu($menuFrugivore)
            ->setCage($cage6);
        $manager->persist($rio);

        $zara = new Animals();
        $zara->setNom('Zara')
            ->setRace('Zèbre des plaines')
            ->setSexe(Sexe::F)
            ->setDateNaissance(new \DateTime('2019-06-12'))
            ->setDateArrivee(new \DateTime('2020-04-20'))
            ->setDomestique(false)
            ->setClasse($mammiferes)
            ->setOrdre($herbivores)
            ->setFamille($elephantides)
            ->setEspece($zebre)
            ->setOrigine($afrique)
            ->setMenu($menuHerbivore)
            ->setCage($cage7);
        $manager->persist($zara);

        // 19. Relations Parents-Animaux (généalogie)
        $simba->addParent($parentSimba);
        $simba->addParent($parentNala);
        $nala->addParent($parentNala);
        $shere->addParent($parentShere);
        $dumbo->addParent($parentDumbo);

        // 20. Relations Enfants-Animaux (généalogie)
        $simba->addEnfant($enfantLion1);
        $simba->addEnfant($enfantLion2);
        $nala->addEnfant($enfantLion1);
        $shere->addEnfant($enfantTigre);

        // 21. Carnets de santé
        $carnetSimba = new Carnets();
        $carnetSimba->setAnimal($simba);
        $manager->persist($carnetSimba);

        $carnetNala = new Carnets();
        $carnetNala->setAnimal($nala);
        $manager->persist($carnetNala);

        $carnetShere = new Carnets();
        $carnetShere->setAnimal($shere);
        $manager->persist($carnetShere);

        $carnetDumbo = new Carnets();
        $carnetDumbo->setAnimal($dumbo);
        $manager->persist($carnetDumbo);

        $carnetKoko = new Carnets();
        $carnetKoko->setAnimal($koko);
        $manager->persist($carnetKoko);

        $carnetBaloo = new Carnets();
        $carnetBaloo->setAnimal($baloo);
        $manager->persist($carnetBaloo);

        $carnetRio = new Carnets();
        $carnetRio->setAnimal($rio);
        $manager->persist($carnetRio);

        $carnetZara = new Carnets();
        $carnetZara->setAnimal($zara);
        $manager->persist($carnetZara);

        // 22. Vaccinations
        $vaccinationSimba1 = new CarnetVaccins();
        $vaccinationSimba1->setCarnet($carnetSimba)
            ->setVaccin($vaccinRage)
            ->setDateVaccination(new \DateTime('2019-04-01'));
        $manager->persist($vaccinationSimba1);

        $vaccinationSimba2 = new CarnetVaccins();
        $vaccinationSimba2->setCarnet($carnetSimba)
            ->setVaccin($vaccinPolyvalent)
            ->setDateVaccination(new \DateTime('2019-10-15'));
        $manager->persist($vaccinationSimba2);

        $vaccinationNala1 = new CarnetVaccins();
        $vaccinationNala1->setCarnet($carnetNala)
            ->setVaccin($vaccinRage)
            ->setDateVaccination(new \DateTime('2020-02-10'));
        $manager->persist($vaccinationNala1);

        $vaccinationShere1 = new CarnetVaccins();
        $vaccinationShere1->setCarnet($carnetShere)
            ->setVaccin($vaccinPeste)
            ->setDateVaccination(new \DateTime('2018-07-15'));
        $manager->persist($vaccinationShere1);

        $vaccinationDumbo1 = new CarnetVaccins();
        $vaccinationDumbo1->setCarnet($carnetDumbo)
            ->setVaccin($vaccinPolyvalent)
            ->setDateVaccination(new \DateTime('2016-10-01'));
        $manager->persist($vaccinationDumbo1);

        $vaccinationKoko1 = new CarnetVaccins();
        $vaccinationKoko1->setCarnet($carnetKoko)
            ->setVaccin($vaccinRage)
            ->setDateVaccination(new \DateTime('2017-06-15'));
        $manager->persist($vaccinationKoko1);

        $vaccinationBaloo1 = new CarnetVaccins();
        $vaccinationBaloo1->setCarnet($carnetBaloo)
            ->setVaccin($vaccinPeste)
            ->setDateVaccination(new \DateTime('2015-08-20'));
        $manager->persist($vaccinationBaloo1);

        $vaccinationRio1 = new CarnetVaccins();
        $vaccinationRio1->setCarnet($carnetRio)
            ->setVaccin($vaccinGrippe)
            ->setDateVaccination(new \DateTime('2020-09-01'));
        $manager->persist($vaccinationRio1);

        // 23. Maladies des animaux
        $maladieSimba = new CarnetMaladies();
        $maladieSimba->setCarnet($carnetSimba)
            ->setMaladie($parasites)
            ->setDateContraction(new \DateTime('2020-03-10'));
        $manager->persist($maladieSimba);

        $maladieKoko = new CarnetMaladies();
        $maladieKoko->setCarnet($carnetKoko)
            ->setMaladie($dermatite)
            ->setDateContraction(new \DateTime('2021-06-05'));
        $manager->persist($maladieKoko);

        $maladieDumbo = new CarnetMaladies();
        $maladieDumbo->setCarnet($carnetDumbo)
            ->setMaladie($arthrite)
            ->setDateContraction(new \DateTime('2022-01-20'));
        $manager->persist($maladieDumbo);

        $maladieRio = new CarnetMaladies();
        $maladieRio->setCarnet($carnetRio)
            ->setMaladie($grippe)
            ->setDateContraction(new \DateTime('2021-11-15'));
        $manager->persist($maladieRio);

        // 24. Relations employés-animaux
        $simba->addEmploye($employe1);
        $nala->addEmploye($employe1);
        $shere->addEmploye($employe1);
        $dumbo->addEmploye($employe3);
        $koko->addEmploye($employe2);
        $baloo->addEmploye($employe3);
        $rio->addEmploye($employe3);
        $zara->addEmploye($employe1);

        // 25. Relations employés-cages
        $employe1->addCage($cage1);
        $employe1->addCage($cage2);
        $employe2->addCage($cage3);
        $employe3->addCage($cage4);
        $employe3->addCage($cage5);
        $employe3->addCage($cage6);
        $employe5->addCage($cage7);

        // 26. Relations adoptants-animaux (pour les animaux adoptables)
        $adoptant1->addAnimal($rio); // Le perroquet est adoptable et domestique
        $adoptant2->addAnimal($nala); // Certains mammifères peuvent être en cours d'adoption
        $adoptant3->addAnimal($baloo);

        $manager->flush();
    }
}
