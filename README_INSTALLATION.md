# Système de Gestion de Présence - Laravel

## Description
Application web simple pour gérer la présence des collaborateurs dans une entreprise.

## Fonctionnalités

### Pour l'Administrateur
- Créer et gérer les collaborateurs
- Consulter toutes les présences
- Filtrer les présences par date, équipe ou collaborateur
- Désactiver/réactiver les comptes
- Voir les statistiques

### Pour le Collaborateur
- Marquer sa présence quotidienne
- Consulter son historique de présences
- Changer son mot de passe (obligatoire au premier login)

## Installation

### Prérequis
- PHP 8.2+
- Composer
- Node.js et npm
- MySQL
- Extension PHP PDO MySQL

### Étapes d'installation

1. **Cloner le projet**
```bash
git clone [url-du-projet]
cd mon_projet
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Installer les dépendances Node.js**
```bash
npm install
```

4. **Configuration de l'environnement**
```bash
# Copier le fichier .env
copy .env.example .env

# Générer la clé d'application
php artisan key:generate
```

5. **Configuration de la base de données**
Modifier le fichier `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=presence_system
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

6. **Créer la base de données MySQL**
```sql
CREATE DATABASE presence_system;
```

7. **Exécuter les migrations et seeders**
```bash
php artisan migrate --seed
```

8. **Compiler les assets**
```bash
npm run build
```

9. **Démarrer le serveur**
```bash
php artisan serve
```

## Utilisation

### Comptes par défaut

**Administrateur :**
- Email: admin@presence.com
- Mot de passe: admin123

**Collaborateurs de test :**
- Email: jean.dupont@presence.com / Mot de passe: password123
- Email: marie.martin@presence.com / Mot de passe: password123
- Email: pierre.durand@presence.com / Mot de passe: password123

### Première connexion
1. Connectez-vous avec un compte collaborateur
2. Vous serez redirigé vers la page de changement de mot de passe
3. Changez votre mot de passe
4. Accédez au dashboard collaborateur

### Interface Administrateur
- Accès: http://localhost:8000/login (compte admin)
- Gestion des collaborateurs
- Consultation des présences
- Statistiques

### Interface Collaborateur
- Accès: http://localhost:8000/login (compte collaborateur)
- Marquage de présence
- Historique personnel

## Structure du projet

```
app/
├── Http/Controllers/
│   ├── Admin/          # Contrôleurs administrateur
│   ├── Auth/           # Authentification
│   └── CollaboratorController.php
├── Models/
│   ├── User.php        # Modèle utilisateur
│   └── Presence.php    # Modèle présence
database/
├── migrations/         # Migrations de base de données
└── seeders/           # Données de test
resources/views/
├── admin/             # Vues administrateur
├── auth/              # Vues d'authentification
├── collaborator/      # Vues collaborateur
└── layouts/           # Layouts communs
```

## Technologies utilisées
- Laravel 12
- Bootstrap 5.3
- MySQL
- Vite (build tool)
- Font Awesome (icônes)

## Notes importantes
- Un collaborateur ne peut marquer sa présence qu'une fois par jour
- Le changement de mot de passe est obligatoire au premier login
- Les comptes peuvent être désactivés par l'administrateur
- Les présences sont filtrées par date, équipe et collaborateur
