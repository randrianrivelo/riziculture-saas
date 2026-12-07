# Riziculture SaaS

Plateforme SaaS de gestion d'exploitations rizicoles en Analamanga (Madagascar).

- **Laravel 12**, PHP 8.2, MySQL 8.0+
- **Interface en malagasy** (`lang/mg`)
- **Isolation multi-tenant** par exploitation
- **Journal d'audit chaîné par HMAC-SHA256**
- **Estimation du rendement** (modèle à 11 variables, seuil N=12)

## Prérequis

- PHP 8.2 avec extensions `pdo_mysql`, `zip`, `mbstring`, `openssl`
- Composer
- Node.js 20+ (pour Vite)
- MySQL 8.0.16+ (ou MariaDB 10.4 en dev)
- XAMPP (optionnel)

## Installation

### 1. Cloner et installer les dépendances

```bash
composer install
npm install

php artisan key:generate

Créer les bases MySQL
sql

CREATE DATABASE riziculture CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE riziculture_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

php artisan migrate:fresh --seed

npm run build

php artisan serve


Fonctionnalités principales

    Authentification : Connexion/inscription, Argon2id, rate limiting (5/min).

    Isolation : Chaque exploitation ne voit que ses données (Global Scope + Policies).

    Rôles : Administrateur (plateforme), Responsable (exploitation), Technicien (terrain).

    Journal d'audit : Chaîne HMAC-SHA256, commande php artisan audit:verify.

    Parcelles : CRUD, désactivation si campagne active.

    Campagnes : Une seule campagne active par parcelle, budget d'eau, alerte de récolte.

    Irrigation : Verrou lockForUpdate, calcul bcmath, refus si budget dépassé.

    Incidents : Déclaration (technicien), validation (responsable), événement IncidentValidated.

    Stocks : Mouvements immuables, alertes de seuil critique, notifications.

    Récoltes : Enregistrement, calcul du total.

    Finances : Dépenses/recettes, note chiffrée, marge calculée sans float.

    Estimation : Modèle à 11 variables (eau, incidents, engrais, activités, météo), seuil N=12, recalcul automatique.

    Météo : API Open-Meteo en temps réel, fallback secours.

    Tableau de bord : Statistiques, graphiques (Chart.js), alertes stock, activités récentes.

    Sécurité Admin : Supervision, connexions, meilleure récolte.

    structure du projet:
      app/
├── Console/Commands/       # audit:verify
├── Enums/                  # 11 enums
├── Events/                 # IncidentValidated, StockCritical...
├── Exceptions/             # Métier
├── Http/
│   ├── Controllers/        # Auth, Admin, Responsable, modules métier
│   ├── Middleware/         # Role, EnsureExploitationExists, SetLocale
│   └── Requests/           # Form Requests
├── Listeners/              # Journaliser, Recalculer, EnvoyerNotification
├── Models/                 # 16 modèles + trait BelongsToExploitation
├── Notifications/          # StockCriticalNotification
├── Policies/               # 10 policies
├── Services/               # Audit, Campagne, Irrigation, Stock, Estimation, Meteo...
└── View/Components/        # WidgetMeteo
database/
├── factories/              # Exploitation, User, Parcelle
├── migrations/             # 8 migrations
└── seeders/                # DatabaseSeeder (6 variétés, 2 exploitations...)
lang/fr/                    # Traductions françaises
lang/mg/                    # Traductions malagasy
resources/
├── css/                    # tokens, public, app-private, components, shell
├── js/                     # app, theme, accueil, shell
└── views/                  # components, layouts, auth, admin, modules...
tests/Feature/              # 18 fichiers de tests


---

### 3. Vérification finale

Lance les commandes suivantes pour t'assurer que tout est en ordre :

```cmd
php artisan test
php artisan audit:verify