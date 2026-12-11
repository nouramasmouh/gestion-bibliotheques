# Gestion des bibliothèques et des exemplaires

Application web réalisée avec Laravel pour gérer des bibliothèques et leurs exemplaires. Chaque exemplaire est identifié par un code-barres unique et rattaché à une bibliothèque.

## Fonctionnalités

- Ajouter, consulter, modifier et supprimer des bibliothèques.
- Ajouter, consulter, modifier et supprimer des exemplaires.
- Consulter l’état d’un exemplaire et sa bibliothèque.
- Vérifier l’unicité du nom des bibliothèques et du code-barres des exemplaires.
- Empêcher la suppression d’une bibliothèque qui contient encore des exemplaires.

## Technologies

- PHP et Laravel
- Blade, HTML et CSS
- MySQL ou MariaDB avec XAMPP

## Base de données

| Table | Champs |
| --- | --- |
| `bibliotheques` | `id`, `Nom`, `description` |
| `exemplaires` | `id`, `CodeBarre`, `Etat`, `bibliotheque_id` |

Une bibliothèque peut contenir zéro, un ou plusieurs exemplaires. Chaque exemplaire appartient à une seule bibliothèque, via la clé étrangère `bibliotheque_id`.

La contrainte `ON DELETE RESTRICT` empêche la suppression d’une bibliothèque tant que des exemplaires lui sont rattachés.

## Installation sous Windows

Il faut disposer de PHP, de Composer et d’un serveur MySQL ou MariaDB. Les commandes ci-dessous s’exécutent dans PowerShell, depuis le dossier du projet.

### 1. Installer les dépendances

```powershell
composer install
```

### 2. Préparer la configuration locale

Pour une première installation, créer le fichier `.env`, puis générer la clé de l’application.

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Démarrer MySQL dans XAMPP et créer une base nommée `gestion_bibliotheques`. Configurer ensuite la connexion dans `.env` avec les paramètres locaux. Voici un exemple pour XAMPP avec l’utilisateur `root` sans mot de passe.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_bibliotheques
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Créer les tables et démarrer l’application

```powershell
php artisan migrate
php artisan serve
```

Ouvrir [http://127.0.0.1:8000](http://127.0.0.1:8000) pour accéder à la liste des bibliothèques.

## Exemple d’utilisation

1. Ajouter une bibliothèque nommée `Bibliothèque Al Amal`.
2. Ajouter un exemplaire `EX-001` dans cette bibliothèque avec l’état `Bon état`.
3. Modifier son état en `Abîmé` en conservant son code-barres.
4. Essayer de supprimer la bibliothèque. L’application affiche un message indiquant qu’elle contient encore un exemplaire.
