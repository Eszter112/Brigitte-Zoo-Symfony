# Guide d'utilisation des Fixtures

## Installation du bundle de fixtures

Si ce n'est pas déjà fait, installez le bundle DoctrineFixturesBundle :

```bash
composer require --dev orm-fixtures
```

## Chargement des fixtures

Pour charger les fixtures dans votre base de données :

```bash
php bin/console doctrine:fixtures:load
```

⚠️ **Attention** : Cette commande va supprimer toutes les données existantes dans la base de données !

Si vous voulez ajouter les fixtures sans supprimer les données existantes :

```bash
php bin/console doctrine:fixtures:load --append
```

## Contenu des fixtures

Les fixtures créent des données pour un zoo fictif avec :

### Classification animale

-   **4 Classes** : Mammifères, Oiseaux, Reptiles, Poissons
-   **4 Ordres** : Carnivores, Herbivores, Primates, Rongeurs
-   **5 Familles** : Félidés, Canidés, Ursidés, Éléphantidés, Hominidés
-   **5 Espèces** : Lion, Tigre, Éléphant d'Afrique, Gorille, Panda Géant

### Infrastructure

-   **4 Origines** : Afrique, Asie, Amérique, Europe
-   **3 Menus** : Carnivore (5kg viande), Herbivore (10kg légumes), Omnivore (2kg viande + 5kg légumes)
-   **4 Fonctionnalités de cages** : Aquarium, Terrarium, Cage standard, Enclos extérieur
-   **3 Allées** gérées par différents employés
-   **5 Cages** réparties dans les allées

### Personnel

-   **4 Postes** : Soigneur animalier, Vétérinaire, Directeur, Agent d'entretien
-   **4 Adresses** dans différentes villes (Paris, Lyon, Marseille, Toulouse)
-   **4 Employés** :
    -   Jean Dupont - Soigneur
    -   Sophie Martin - Vétérinaire
    -   Marc Bernard - Soigneur
    -   Marie Petit - Directrice

### Animaux

-   **6 Animaux** avec des données complètes :
    -   Simba (Lion mâle d'Afrique, né en 2018)
    -   Nala (Lionne d'Afrique, née en 2019)
    -   Shere Khan (Tigre du Bengale, né en 2017)
    -   Dumbo (Éléphant de savane, né en 2015)
    -   Koko (Gorille des montagnes femelle, née en 2016)
    -   Baloo (Panda Géant, né en 2014)

### Carnets de santé

-   **6 Carnets** (un par animal)
-   **2 Vaccins** : Vaccin contre la rage, Vaccin contre la peste
-   **3 Vaccinations** enregistrées
-   **3 Maladies** : Grippe aviaire, Parasites intestinaux, Dermatite
-   **2 Maladies contractées** par des animaux (avec dates)

### Relations

-   Employés assignés à des animaux
-   Employés assignés à des cages
-   Animaux dans leurs cages respectives
-   Vaccinations et maladies liées aux carnets de santé

## Vérification

Après le chargement des fixtures, vous pouvez vérifier que tout s'est bien passé en consultant les tables de votre base de données ou en utilisant les commandes Doctrine :

```bash
# Afficher tous les animaux
php bin/console doctrine:query:dql "SELECT a FROM App\Entity\Animals a"

# Afficher tous les employés
php bin/console doctrine:query:dql "SELECT e FROM App\Entity\Employes e"
```
