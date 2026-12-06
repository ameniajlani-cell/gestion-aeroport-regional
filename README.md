# Gestion d'un aéroport régional

Application web de gestion d'un aéroport régional : compagnies aériennes, flotte d'avions, planification des vols, passagers et réservations de sièges.

Projet réalisé avec **Symfony 7.4** dans le cadre de la 4ème année.
Auteur : *(à compléter : nom, groupe)*

## Fonctionnalités

- **Compagnies** : ajout, consultation, modification, suppression.
- **Avions** : gestion de la flotte avec capacité et statut (actif, en maintenance, hors service).
- **Vols** : planification avec compagnie, avion, destination, date et heure de départ.
- **Passagers** : fiche passager avec son passeport (relation 1-1), enregistrés ensemble dans un seul formulaire.
- **Réservations** : réservation d'un siège sur un vol, annulation.
- **Recherche** des vols par destination et/ou par date.
- **Fiche détaillée d'un vol** : informations, taux de remplissage, liste des passagers avec leur siège et leur passeport.
- **Tableau de bord** : compteurs et prochains départs.

## Technologies

PHP 8.2+, Symfony 7.4, Doctrine ORM + Migrations + Fixtures, Twig, MySQL/MariaDB, Bootstrap 5 (CDN).

## Modèle de données

```mermaid
erDiagram
    COMPAGNIE ||--o{ AVION : possede
    COMPAGNIE ||--o{ VOL : opere
    AVION ||--o{ VOL : effectue
    VOL ||--o{ RESERVATION : contient
    PASSAGER ||--o{ RESERVATION : effectue
    PASSAGER ||--|| PASSEPORT : possede
```

| Relation | Type | Détail |
|---|---|---|
| Compagnie → Avion | 1-N | un avion appartient à une compagnie |
| Compagnie → Vol | 1-N | un vol est opéré par une compagnie |
| Avion → Vol | 1-N | un avion peut effectuer plusieurs vols |
| Passager ↔ Passeport | **1-1** | clé étrangère unique, enregistrement et suppression en cascade |
| Vol ↔ Passager | N-N | via la table `reservation` (siège, date), deux relations 1-N |

## Règles de gestion

| Règle | Description | Où |
|---|---|---|
| R1 | Un vol n'utilise qu'un avion **actif** | `Vol::validerRegles()` |
| R2 | L'avion doit appartenir à la compagnie du vol | `Vol::validerRegles()` |
| R3 | Un nouveau vol part dans le futur | `Vol::validerRegles()` |
| R4 | Un même avion ne peut pas avoir deux vols à moins de 3 h d'écart | `VolType` + `VolRepository::avionOccupe()` |
| R5 | Numéro de vol unique | `UniqueEntity` |
| R6 | Réservations limitées à la capacité de l'avion | `VolController::show()` |
| R7 | Siège compris entre 1 et la capacité, et non déjà pris | `Reservation::validerRegles()` + `UniqueEntity` |
| R8 | Un passager ne réserve qu'une fois le même vol | `UniqueEntity` |
| R9 | Pas de réservation sur un vol déjà parti | `Reservation::validerRegles()` + `VolController::show()` |
| R10 | (bonus) Capacité d'un avion non réductible sous un siège déjà réservé | `AvionType` |
| R11 | Suppression bloquée si l'élément est utilisé (compagnie, avion, passager) ; supprimer un vol supprime ses réservations ; supprimer un passager supprime son passeport | clés étrangères + `ForeignKeyConstraintViolationException` |

## Sécurité

- Toutes les requêtes passent par Doctrine (requêtes préparées) : pas d'injection SQL.
- Twig échappe toutes les sorties par défaut : pas de faille XSS.
- Les suppressions et annulations se font en **POST uniquement**, avec un **jeton CSRF**.
- Les formulaires Symfony intègrent leur propre jeton CSRF.

## Installation (Windows + XAMPP)

**Prérequis** : PHP 8.2+ avec les extensions `intl` et `pdo_mysql`, Composer, MySQL ou MariaDB démarré.

```bash
# 1. Récupérer le projet puis installer les dépendances
composer install

# 2. Créer le fichier .env.local à la racine, avec VOTRE version de serveur :
#    DATABASE_URL="mysql://root:@127.0.0.1:3306/aeroport?serverVersion=10.4.32-MariaDB&charset=utf8mb4"

# 3. Créer la base, les tables et les données de démonstration
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load

# 4. Lancer le serveur
php -S localhost:8000 -t public
```

Ouvrir ensuite http://localhost:8000.

*Alternative* : créer une base `aeroport` dans phpMyAdmin et importer `database/aeroport.sql`.

Pour remettre les données de démonstration à zéro à tout moment : `php bin/console doctrine:fixtures:load`.

## Pages principales

| URL | Page |
|---|---|
| `/` | Tableau de bord |
| `/compagnie` | Compagnies |
| `/avion` | Flotte |
| `/vol` | Vols et recherche (`?destination=...&date=AAAA-MM-JJ`) |
| `/vol/{id}` | Fiche détaillée d'un vol, passagers et réservations |
| `/passager` | Passagers et passeports |

## Structure

```
src/
  Controller/   Home, Compagnie, Avion, Vol, Passager, Reservation
  Entity/       Compagnie, Avion, Vol, Passager, Passeport, Reservation
  Enum/         StatutAvion
  Form/         un formulaire par entité (+ PasseportType imbriqué)
  Repository/   requêtes (JOIN, recherche, règle R4)
  DataFixtures/ données de démonstration
templates/      base.html.twig + un dossier par module
migrations/     structure de la base
docs/           TESTS.md, DEMO.md, screenshots/
```



## Améliorations possibles

Authentification (rôles administrateur et agent), pagination des listes, export PDF de la liste des passagers, tests automatisés PHPUnit, choix du siège sur un plan de cabine.
