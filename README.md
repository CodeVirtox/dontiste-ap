# 🦷 DontiClinic - Dental Clinic Management ERP & Patient Portal

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12" />
  <img src="https://img.shields.io/badge/Filament-4.0-E0A82E?style=for-the-badge&logo=filament&logoColor=white" alt="Filament 4" />
  <img src="https://img.shields.io/badge/Livewire-3.x-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 3" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS 4" />
  <img src="https://img.shields.io/badge/MySQL-Supported-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
</p>

**DontiClinic** est une solution web complète de gestion pour cabinets dentaires (ERP Dentiste) combinant un **site vitrine moderne avec prise de rendez-vous en ligne** et un **tableau de bord administratif puissant (Filament v4)** pour les praticiens et leurs assistants.

---

## 📌 Fonctionnalités Principales (Features)

### 🌐 1. Site Public & Portail Patients
- **Prise de Rendez-vous en Ligne** : Formulaire interactif avec sélection de service, date, heure et gestion de l'urgence.
- **Catalogue des Soins & Services** : Présentation détaillée des prestations dentaires et tarifs.
- **Galerie Avant / Après (Smile Makeover)** : Visualisation des résultats de soins esthétiques.
- **Avis & Témoignages Patients** : Système de soumission d'avis avec modération préalable.
- **Blog Dentaire** : Articles et conseils d'hygiène bucco-dentaire optimisés pour le référencement (SEO).
- **Formulaire de Contact Rapide & WhatsApp** : Prise de contact directe et intégration WhatsApp.
- **Support Multilingue** : Bascule fluide entre Français, Arabe (العربية) et Anglais (`/locale/{lang}`).

### 🩺 2. Tableau de Bord Médical & ERP (Filament Admin)
- **Gestion des Rendez-vous & Calendrier** : Vue d'ensemble, filtrage par statut (*En attente, Confirmé, Arrivé, Complété, Annulé*).
- **Dossiers Patients (Patients Management)** : Fiche patient complète, historique des consultations et paiements.
- **Gestion Financière** :
  - Facturation (création d'invoices avec impression et export).
  - Suivi des dépenses de la clinique (fournitures médicales, charges).
  - Graphiques comparatifs des revenus vs dépenses en temps réel.
- **Horaires de Travail & Disponibilités** : Configuration des plages horaires d'ouverture et blocage des indisponibilités du médecin.
- **Gestion des Rôles & Permissions (Spatie)** :
  - **Doctor (Admin)** : Accès complet (patients, finances, rapports, paramètres).
  - **Assistant** : Accès opérationnel dédié à l'accueil et la prise de rendez-vous.
- **Paramètres de la Clinique** : Personnalisation du nom, logo, adresse, réseaux sociaux et notifications WhatsApp/Email.

---

## 🛠️ Stack Technologique (Tech Stack)

| Composant | Technologie |
| :--- | :--- |
| **Backend Framework** | **Laravel 12** (PHP 8.2+) |
| **Admin Panel** | **Filament v4** (TALL Stack) |
| **Composants Dynamiques** | **Livewire 3** |
| **Styling & UI** | **Tailwind CSS v4** + Heroicons |
| **Build Tool** | **Vite** |
| **Base de Données** | **MySQL / MariaDB** (ou SQLite) |
| **Gestion des Rôles** | **Spatie Laravel Permission** |

---

## 🚀 Guide d'Installation Locale (Step-by-Step Setup)

### 📋 Prérequis
- **PHP** : `>= 8.2` (avec extensions `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `curl`)
- **Composer** : `>= 2.x`
- **Node.js & npm** : Node `>= 18.x`
- **Serveur MySQL** (ex: XAMPP, WampServer, Laragon)

---

### 1. Cloner le projet
```bash
git clone https://github.com/CodeVirtox/dontiste-ap.git
cd dontiste-ap
```

### 2. Installer les dépendances PHP
```bash
composer install
```

### 3. Configurer l'environnement (`.env`)
Copiez le fichier d'exemple `.env.example` vers `.env` :
```bash
cp .env.example .env
```

Ouvrez `.env` et vérifiez la configuration de la base de données (ex: MySQL avec XAMPP) :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donticlinic
DB_USERNAME=root
DB_PASSWORD=
```
> 💡 *Assurez-vous d'avoir créé la base de données `donticlinic` dans phpMyAdmin.*

### 4. Générer la clé d'application & lancer les Migrations
Générez la clé et initialisez les tables avec les données de démonstration :
```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

### 5. Installer les dépendances Frontend & Compiler
```bash
npm install
npm run build
```
*(Pour le développement avec rechargement à chaud : `npm run dev`)*

### 6. Lancer le serveur local
```bash
php artisan serve
```

---

## 🌐 Accès aux Interfaces

| Interface | URL |
| :--- | :--- |
| **Site Vitrine & Réservations** | [http://127.0.0.1:8000](http://127.0.0.1:8000) |
| **Espace Administration (Filament)** | [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin) |

---

## 🔐 Identifiants de Démonstration (Demo Accounts)

Les comptes suivants sont créés automatiquement via les Seeders :

| Rôle | Email | Mot de passe | Permissions |
| :--- | :--- | :--- | :--- |
| **Doctor / Admin** | `doctor@clinic.test` | `password` | Accès complet (Admin + Finances + Analytics + Paramètres) |
| **Assistant** | `assistant@clinic.test` | `password` | Gestion des rendez-vous et réception patients |

---

## 📦 Commandes Utiles (Artisan Commands)

```bash
# Vider les caches
php artisan optimize:clear

# Mettre à niveau les assets Filament
php artisan filament:upgrade

# Réinitialiser la base de données avec les données de démo
php artisan migrate:fresh --seed
```

---

## 📄 Licence
Ce projet est sous licence [MIT](LICENSE).
