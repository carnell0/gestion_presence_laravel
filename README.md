# Système de Gestion de Présence (Laravel 12)

Application simple pour gérer la présence des collaborateurs.

## Fonctionnalités
- Authentification (admin, collaborateur)
- Admin: CRUD Collaborateurs (création avec mot de passe par défaut), désactivation/réactivation, consultation des présences avec filtres
- Collaborateur: marquer sa présence 1x/jour, historique personnel
- Changement de mot de passe obligatoire au premier login

## Prérequis
- PHP 8.2+
- Composer
- Node.js + npm
- MySQL/MariaDB (PDO MySQL activé)

## Installation
1) Cloner le projet et installer les dépendances PHP
```
composer install
```
2) Configurer l'environnement
```
copy .env.example .env
php artisan key:generate
```
3) Configurer la base de données MySQL dans `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=presence_system
DB_USERNAME=root
DB_PASSWORD=
```
Créer la base si nécessaire:
```
CREATE DATABASE presence_system;
```
4) Lancer les migrations et seeders
```
php artisan migrate --seed
```
5) Installer les dépendances front et démarrer Vite (optionnel en dev)
```
npm install
npm run dev
```
6) Démarrer l'application
```
php artisan serve
Vous pouvez aussi juste faire : composer run dev
Cette commande fait npm run dev + php artisan serve
```

## Comptes de test
- Admin: `admin@presence.com` / `admin123`
- Collaborateurs: `jean.dupont@presence.com`, `marie.martin@presence.com`, `pierre.durand@presence.com` (mot de passe `password123`)

## Utilisation
- Admin
  - Dashboard: `/admin/dashboard`
  - Collaborateurs (CRUD): `/admin/users`
  - Présences: `/admin/presences`
- Collaborateur
  - Dashboard: `/collaborator/dashboard`
  - Historique: `/collaborator/history`

## Front-end (Bootstrap)
- Bootstrap 5 est chargé via CDN dans `resources/views/layouts/app.blade.php` (simple et immédiat).
- Option Vite: si vous préférez, installez et importez Bootstrap via Vite:
  - `npm i bootstrap@5`
  - Dans `resources/js/app.js`:
    ```js
    import 'bootstrap/dist/css/bootstrap.min.css'
    import 'bootstrap'
    ```
  - Puis: `npm run dev`

## Fuseau horaire
- Configuré sur Bénin: `Africa/Porto-Novo` dans `config/app.php`.

## Remarques
- Le mot de passe par défaut pour les nouveaux collaborateurs est `password123`; il doit être changé au premier login.
