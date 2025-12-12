# Gestion Administrative

Application de gestion des procédures administratives (actes de naissance, décès, mariage, etc.) avec Laravel API et React frontend.

## Architecture

- **Backend**: Laravel 11 + Sanctum (API REST)
- **Frontend**: React 18 + TypeScript + Vite + Tailwind CSS
- **Admin Panel**: Laravel Filament
- **Database**: MySQL/PostgreSQL
- **Authentication**: Laravel Sanctum

## Structure du Projet

```
gestion-administrative/
├── backend/          # API Laravel
├── frontend/         # Application React
└── admin/           # Panel d'administration Filament
```

## Installation

### Prérequis

- PHP 8.3+
- Node.js 18+
- Composer
- MySQL/PostgreSQL
- Git

### Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```

### Frontend (React)

```bash
cd frontend
npm install
npm run dev
```

### Configuration de la base de données

Dans `backend/.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_administrative
DB_USERNAME=root
DB_PASSWORD=
```

## Fonctionnalités

### Authentification
- Inscription/Connexion
- Rôles: Admin, Agent, Citoyen
- Tokens JWT via Sanctum

### Gestion des Dossiers
- Création de dossiers (naissance, décès, mariage, autre)
- Suivi du statut (en_attente, en_cours, approuve, rejete, archive)
- Upload de documents
- Historique des modifications

### Actes Administratifs
- Génération d'actes
- Validation et signature
- Export PDF
- Codes QR

### Demandes
- Soumission de demandes
- Suivi en temps réel
- Notifications

### Administration
- Tableau de bord statistique
- Validation des dossiers
- Gestion des utilisateurs
- Rapports

## API Endpoints

### Authentification
- `POST /api/auth/register` - Inscription
- `POST /api/auth/login` - Connexion
- `POST /api/auth/logout` - Déconnexion
- `GET /api/auth/me` - Profil utilisateur

### Dossiers
- `GET /api/dossiers` - Lister les dossiers
- `POST /api/dossiers` - Créer un dossier
- `GET /api/dossiers/{id}` - Voir un dossier
- `PUT /api/dossiers/{id}` - Mettre à jour
- `DELETE /api/dossiers/{id}` - Supprimer

### Actes
- `GET /api/actes` - Lister les actes
- `POST /api/actes` - Créer un acte
- `GET /api/actes/{id}` - Voir un acte

### Demandes
- `GET /api/demandes` - Lister les demandes
- `POST /api/demandes` - Créer une demande
- `GET /api/demandes/{id}` - Voir une demande

### Administration
- `GET /api/admin/statistics` - Statistiques
- `GET /api/admin/dossiers/pending` - Dossiers en attente
- `POST /api/admin/dossiers/{id}/approve` - Approuver
- `POST /api/admin/dossiers/{id}/reject` - Rejeter

## Développement

### Lancer les serveurs

```bash
# Backend (port 8000)
cd backend && php artisan serve

# Frontend (port 5173)
cd frontend && npm run dev
```

### Panel d'administration

```bash
cd backend
php artisan filament:install
php artisan serve
# Accès: http://localhost:8000/admin
```

## Technologies Utilisées

### Backend
- Laravel 11
- Laravel Sanctum
- Laravel Filament
- MySQL/PostgreSQL

### Frontend
- React 18
- TypeScript
- Vite
- Tailwind CSS
- React Router
- TanStack Query
- React Hook Form
- Zod
- Heroicons

## Déploiement

### Production

1. Configurer les variables d'environnement
2. Lancer les migrations: `php artisan migrate --force`
3. Optimiser: `php artisan config:cache && php artisan route:cache`
4. Builder le frontend: `npm run build`
5. Configurer le serveur web (Nginx/Apache)

### Docker

```bash
docker-compose up -d
```

## Contribuer

1. Fork le projet
2. Créer une branche: `git checkout -b feature/nouvelle-fonctionnalite`
3. Commit: `git commit -am 'Ajout nouvelle fonctionnalité'`
4. Push: `git push origin feature/nouvelle-fonctionnalite`
5. Pull Request

## Licence

MIT License
