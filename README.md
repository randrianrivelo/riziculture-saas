# Riziculture SaaS

Plateforme SaaS de gestion d'exploitations rizicoles en Analamanga (Madagascar).

- **Laravel 12**, PHP 8.2, MySQL 8.0.16+ (ou MariaDB 10.4 en dev)
- **Interface en malagasy** (`lang/mg`)
- **Isolation multi-tenant** par exploitation
- **Journal d'audit chaîné par HMAC-SHA256**

## Prérequis

- PHP 8.2 avec extensions `pdo_mysql`, `zip`, `mbstring`, `openssl`
- Composer
- Node.js 20+ (pour Vite)
- MySQL 8.0.16+ (recommandé) ou MariaDB 10.4 (dev, CHECK non appliqués)
- XAMPP (optionnel, pour Apache/MySQL)

## Installation

### 1. Cloner et installer les dépendances

```bash
composer install
npm install
```

### 2. Configurer l'environnement

Copier `.env.example` vers `.env` :

```bash
cp .env.example .env
```

Puis renseigner :

- `DB_DATABASE=riziculture`
- `DB_USERNAME=root`
- `DB_PASSWORD=` (vide sous XAMPP)
- `AUDIT_HMAC_KEY=` → générer avec :
  ```bash
  php -r "echo bin2hex(random_bytes(32));"
  ```

### 3. Générer la clé d'application

```bash
php artisan key:generate
```

### 4. Créer les bases MySQL

Via phpMyAdmin ou en ligne de commande :

```sql
CREATE DATABASE riziculture CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE riziculture_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Migrer et semer

```bash
php artisan migrate:fresh --seed
```

### 6. Compiler les assets

```bash
npm run build
```

### 7. Lancer le serveur

```bash
php artisan serve
```

Ouvrir `http://127.0.0.1:8000`.

## Comptes de démonstration

Tous les comptes ont le mot de passe **`password123`**.

| Email | Rôle | Exploitation |
|---|---|---|
| `admin@riziculture.mg` | Administrateur plateforme | — |
| `responsable1@riziculture.mg` | Responsable | Rizières d'Antananarivo |
| `responsable2@riziculture.mg` | Responsable | Rizières d'Ambohidratrimo |
| `technicien1.1@riziculture.mg` | Technicien | Rizières d'Antananarivo |
| `technicien1.2@riziculture.mg` | Technicien | Rizières d'Antananarivo |
| `technicien2.1@riziculture.mg` | Technicien | Rizières d'Ambohidratrimo |
| `technicien2.2@riziculture.mg` | Technicien | Rizières d'Ambohidratrimo |

> ⚠️ **Données de démonstration** : toutes les valeurs agronomiques sont fictives et marquées `DONNÉES DE DÉMONSTRATION`.

## Tests

```bash
php artisan test
```

Attendu : **28 tests, 62 assertions**.

> Les tests tournent sur MySQL (`riziculture_test`) car les verrous nommés et les colonnes générées stockées ne sont pas supportés par SQLite.

## Journal d'audit

Vérifier l'intégrité des chaînes :

```bash
php artisan audit:verify
```

Attendu : `Chaîne platform : OK` + une ligne par exploitation.

Chaque chaîne est protégée par un **verrou nommé MySQL** (`GET_LOCK`) et scellée par **HMAC-SHA256**. Une modification manuelle d'une entrée est détectée.

## Écarts assumés (environnement de dev)

- **MariaDB 10.4** (XAMPP) au lieu de MySQL 8.0.16+ : les contraintes `CHECK` sont **acceptées mais non appliquées**. La règle métier reste garantie par les Services (testés). La cible production est MySQL 8.0.16+.
- **AES-256-GCM** activé (supporté par Laravel 12).

## Structure du projet

```
app/
├── Console/Commands/       # audit:verify
├── Enums/                  # 11 enums (Role, StatutCampagne, etc.)
├── Http/
│   ├── Controllers/        # Auth, Admin
│   ├── Middleware/         # RoleMiddleware
│   └── Requests/           # LoginRequest
├── Models/                 # 16 modèles + trait BelongsToExploitation
├── Policies/               # Exploitation, User, Parcelle
└── Services/               # AuditService, AuditChainVerifier
database/
├── factories/              # Exploitation, User, Parcelle
├── migrations/             # 5 migrations (16 tables)
└── seeders/                # DatabaseSeeder
lang/mg/                    # Traductions malagasy
resources/views/
├── components/             # 6 composants Blade réutilisables
├── layouts/                # Layout principal
├── auth/                   # Connexion
├── admin/                  # Administration
└── parcelles/              # Preuve d'isolation
tests/Feature/              # 6 fichiers de tests
```

## Soutenance

Chaque migration, Policy, transaction et test est commenté en français et **explicable ligne par ligne** :

- `BelongsToExploitation` : Global Scope + remplissage auto
- `AuditService` : verrou nommé + HMAC + JSON canonique
- `Campagne` : colonne générée `parcelle_active_id` (1 seule campagne active par parcelle)
- `MouvementStock` : immuable (updating/deleting lèvent une exception)
- `LoginRequest` : rate limiting 5/min par email+IP

## Sprint 2 — fonctionnalités

- **Techniciens (US06)** : le responsable crée, modifie et désactive les techniciens de son exploitation. Rôle et exploitation imposés côté serveur.
- **Variétés (US08)** : l'administrateur gère variétés et calendriers culturaux. Archivage au lieu de suppression.
- **Parcelles (US09)** : CRUD pour le responsable, lecture pour le technicien, désactivation si campagne active.
- **Campagnes (US10, US11)** : une seule campagne active par parcelle (verrou nommé + index unique sur `parcelle_active_id`). Clôture irréversible.
- **Irrigation (US16)** : verrou `lockForUpdate` sur la campagne, calcul `bcadd`, refus si dépassement du budget d'eau.
- **Incidents (US19, US20)** : déclaration technicien, décision responsable, événement `IncidentValidated` après commit.

## Sprint 4 — fonctionnalités

- **Tableau de bord (US27)** : agrégation par exploitation (campagnes actives, eau, récoltes, marges, alertes stock, activités récentes). Cache 5 min invalidé par `DonneesExploitationModifiees`.
- **Météo (US28)** : `MeteoService` appelle Open-Meteo (gratuit, sans clé). Fallback `source = secours` si l'API échoue.
- **Notifications (US29)** : page `/notifications`, compteur non-lu dans le header, marquer comme lu / tout lire. Listener `StockCritical` → notification database aux responsables.
- **Supervision (US30)** : page `/admin/supervision` réservée à l'administrateur (stats plateforme, dernières connexions).
- **`preventLazyLoading`** activé en dev pour repérer les N+1.