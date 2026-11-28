# Wellora

## Description

Wellora est une plateforme web dédiée au bien-être et à la santé mentale
des étudiants. Elle combine l'accompagnement par des professionnels avec
des outils de suivi personnel et d'auto-assistance. La plateforme vise à
aider les étudiants à mieux gérer leur quotidien, à accéder à un
accompagnement adapté et à échanger entre eux dans un espace de
communication anonyme.

Ses principaux objectifs sont de : 
- Gérer le stress et renforcer la motivation 
- Améliorer la qualité du sommeil et faciliter l'organisation 
- Encourager l'entraide et le partage entre étudiants
- Sensibiliser les étudiants aux enjeux de la santé mentale.

## Table des matières

- [Installation](#installation)
- [Utilisation](#utilisation)
- [Architecture](#architecture)
- [Contribution](#contribution)
- [Licence](#licence)

## Installation

### Prérequis

- WAMP (Apache, MySQL et PHP)
- PHP avec l'extension PDO MySQL activée
- Un navigateur web

### Étapes

1. Clonez le dépôt dans le dossier `www` de WAMP :

   ```bash
   git clone <URL_DU_DEPOT>
   cd <DOSSIER_DU_PROJET>
   ```

   Vous pouvez aussi copier directement le dossier du projet dans `C:\wamp64\www\`.

2. Démarrez WAMP et vérifiez qu'Apache et MySQL sont actifs.

3. Ouvrez phpMyAdmin : [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).

4. Importez le fichier `database/counselor-db.sql`. Il initialise la base de données `counselor-db`.

5. Vérifiez les paramètres de connexion dans `config/database.php` :

   - Hôte : `localhost`
   - Base de données : `counselor-db`
   - Utilisateur : `root`
   - Mot de passe : vide par défaut

   Adaptez ces paramètres si votre configuration MySQL est différente.

6. Ouvrez le projet dans votre navigateur :

   `http://localhost/<DOSSIER_DU_PROJET>/`

## Utilisation

- Accédez à l'application depuis son URL locale.
- Connectez-vous avec un compte existant.
- Les accès aux tableaux de bord sont contrôlés selon le rôle du compte : `admin`, `Etudiant` ou `psychologue`.

**Remarque :** les liens d'inscription présents dans la navigation ne correspondent pas encore à des routes d'inscription implémentées.

## Architecture

Le projet suit une architecture MVC avec des objets de données PHP et PDO :

- `index.php` : point d'entrée et routage des pages.
- `Controllers/` : traitement des actions et logique applicative.
- `Models/` : objets métier et accès aux données.
- `Views/` : interfaces utilisateur.
- `config/database.php` : configuration de la connexion PDO à MySQL.
- `database/counselor-db.sql` : script SQL de création de la base de données.

## Contribution

1. Forkez le dépôt GitHub.
2. Clonez votre fork en local.
3. Créez une branche pour votre modification.
4. Commitez vos changements et poussez la branche.
5. Ouvrez une Pull Request.

## Licence

Aucune licence n'est actuellement précisée dans le dépôt. Ajoutez un fichier `LICENSE` pour définir les conditions d'utilisation, de modification et de redistribution du projet.
