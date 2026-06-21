# Gestion des Formations

Bienvenue dans le projet **Gestion des Formations**. Il s'agit d'une application web développée en **PHP** (avec **PDO**) et **MySQL**, conçue pour gérer un catalogue de formations, les inscriptions des clients, ainsi que l'administration globale des cours et des formateurs.

## Fonctionnalités Principales

Le système est divisé en deux grandes parties : **Client** et **Administration**.

### 1. Espace Client (`/client/`)
- **Catalogue de formations** : Les clients peuvent parcourir la liste des formations disponibles, filtrées par domaines, sujets, cours, villes, etc.
- **Inscriptions** : Les clients connectés peuvent s'inscrire à des dates de formations spécifiques.
- **Tableau de bord client** : Consultation des historiques d'inscription.

### 2. Espace Administration (`/admin/`)
- **Gestion des Référentiels** : L'administrateur peut ajouter, modifier ou supprimer des entités de base telles que les Pays, Villes, Domaines et Sujets.
- **Gestion des Cours et Formations** : Création de nouveaux cours et association pour créer des "Formations" (qui lient un cours, une ville, un formateur et un prix).
- **Gestion des Formateurs** : Ajout de formateurs et de leurs modalités (présentiel ou distanciel).
- **Gestion des Dates** : Planification des dates pour chaque formation.

### 3. Authentification (`/auth/`)
- **Inscription** : Permet aux nouveaux clients de se créer un compte.
- **Connexion / Déconnexion** : Gestion de l'accès sécurisé pour les clients et les administrateurs. 

## Structure de la Base de Données

Le schéma de la base de données (situé dans `db_files/db.sql`) comprend les tables suivantes :
- `utilisateurs` : Stocke les informations des utilisateurs, avec leurs rôles (`admin` ou `client`).
- `pays` & `villes` : Référentiels géographiques.
- `domaines`, `sujets`, `cours` : Hiérarchie pour classer les thématiques d'apprentissage.
- `formateurs` : Liste des formateurs.
- `formations` : Table pivot centrale associant un cours, une ville, un formateur et définissant le prix.
- `dates_formations` : Les différentes sessions planifiées pour une formation donnée.
- `inscriptions` : Relie un utilisateur (client) à une date de formation.

## Installation et Déploiement

1. **Base de données** : 
   - Créez une base de données MySQL vide.
   - Importez le fichier `db_files/db.sql` pour créer les tables.
   - (Optionnel) Importez le fichier `db_files/seed.sql` pour remplir la base de données avec des données de test (incluant un compte admin par défaut `admin@formation.com` / `test1234`).
2. **Configuration** :
   - Éditez le fichier `config.php` situé à la racine du projet pour mettre à jour les identifiants de connexion à la base de données (`$host`, `$db`, `$user`, `$pass`).
3. **Lancement** :
   - Placez le dossier du projet dans le répertoire web de votre serveur local (ex: `htdocs` pour XAMPP ou `www` pour WAMP).
   - Accédez au projet depuis votre navigateur via l'URL locale (ex: `http://localhost/Gestion_des_formations/`).

## Création d'un Compte Administrateur

Pour créer un premier compte administrateur (si vous n'utilisez pas le fichier `seed.sql`), vous pouvez utiliser le script `create_admin.php` situé à la racine du projet. 
Accédez simplement à `http://localhost/Gestion_des_formations/create_admin.php` depuis votre navigateur, remplissez le formulaire, puis supprimez le fichier par mesure de sécurité une fois le compte créé.
