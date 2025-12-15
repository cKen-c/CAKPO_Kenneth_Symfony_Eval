# Évaluation Symfony - Kenneth CAKPO

## Description

Application web de gestion de tâches développée avec Symfony 7.4. Permet aux utilisateurs de créer, modifier et supprimer des tâches, avec une interface d'administration.

## Fonctionnalités

- Inscription et connexion des utilisateurs
- Gestion des tâches (CRUD : Créer, Lire, Modifier, Supprimer)
- Interface administrateur pour gérer toutes les tâches
- Utilisation de Doctrine ORM pour la persistance des données
- Templates avec Twig
- JavaScript avec Stimulus pour l'interactivité front-end
- Sécurité avec le composant Security de Symfony

## Prérequis

- PHP >= 8.2
- Composer
- Base de données compatible avec Doctrine (MySQL, PostgreSQL, SQLite, etc.)
- Symfony CLI (recommandé pour le développement)

## Installation

1. Cloner le dépôt :
   ```
   git clone <url-du-dépôt>
   cd CAKPO_Kenneth_symfony_eval
   ```

2. Installer les dépendances PHP :
   ```
   composer install
   ```

3. Configurer l'environnement :
   - Copier le fichier `.env` et ajuster les paramètres de configuration (base de données, mailer, etc.)

4. Créer la base de données :
   ```
   php bin/console doctrine:database:create
   ```

5. Exécuter les migrations de base de données :
   ```
   php bin/console doctrine:migrations:migrate
   ```

6. (Optionnel) Charger des données de test si des fixtures sont disponibles :
   ```
   php bin/console doctrine:fixtures:load
   ```

## Utilisation

1. Lancer le serveur de développement :
   ```
   symfony server:start
   ```
   Ou alternativement :
   ```
   php bin/console cache:clear
   php -S localhost:8000 -t public
   ```

2. Accéder à l'application dans un navigateur : http://localhost:8000

3. S'inscrire en tant que nouvel utilisateur, se connecter, puis créer et gérer des tâches.

## Tests

Exécuter la suite de tests unitaires et fonctionnels :
```
php bin/phpunit
```

## Structure du projet

- `src/Controller/` : Contrôleurs de l'application (TaskController, AdminTaskController, RegistrationController, SecurityController)
- `src/Entity/` : Entités Doctrine (Task, User)
- `src/Form/` : Types de formulaires Symfony
- `src/Repository/` : Repositories Doctrine
- `src/Security/` : Classes de sécurité (authentificateur)
- `templates/` : Templates Twig pour les vues
- `assets/` : Ressources front-end (CSS, JavaScript, contrôleurs Stimulus)
- `migrations/` : Migrations Doctrine pour l'évolution du schéma de base de données
- `config/` : Configuration Symfony
- `public/` : Point d'entrée de l'application

## Déploiement

Pour déployer en production :
- Configurer les variables d'environnement pour la production
- Utiliser un serveur web comme Apache ou Nginx avec PHP-FPM
- Optimiser les assets avec le système AssetMapper de Symfony
- Configurer les permissions des dossiers `var/` et `public/`
- Activer le cache et l'optimisation

## Contribution

1. Forker le projet
2. Créer une branche pour votre fonctionnalité (`git checkout -b feature/ma-fonctionnalite`)
3. Commiter vos changements (`git commit -am 'Ajout de ma fonctionnalité'`)
4. Pousser vers la branche (`git push origin feature/ma-fonctionnalite`)
5. Créer une Pull Request

## Licence

Propriétaire