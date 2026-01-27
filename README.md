# TifawinSouk

**TifawinSouk** est une application web développée avec **Laravel** pour une PME marocaine spécialisée dans le commerce local.  
Elle propose :

- un **back-office sécurisé** pour la gestion du catalogue (catégories & produits),
- une **interface publique minimale** permettant aux clients de consulter les catégories et les produits.

---

## Objectifs du projet

- Permettre au **personnel administratif** de gérer facilement les catégories et les produits (CRUD).
- Offrir aux **clients** une navigation simple par catégorie et un accès aux fiches produits.
- Mettre en place une architecture claire et maintenable avec Laravel.

---

## Fonctionnalités

### Authentification
- Authentification sécurisée pour l’accès au back-office.
- Compte administrateur requis.
- Basée sur Laravel Breeze / UI (ou équivalent).

---

### Gestion des catégories (Back-office)
- Création, modification, suppression (Soft Delete si activé).
- Affichage de la liste des catégories.

**Champs :**
- `id`
- `nom`
- `slug`
- `description`
- `created_at`, `updated_at`

---

### Gestion des produits (Back-office)
- CRUD complet des produits.
- Upload basique d’images (stockage via `storage`).
- Suppression logique grâce à **SoftDeletes** (restauration possible).

**Champs :**
- `id`
- `nom`
- `reference`
- `description_courte`
- `prix`
- `stock`
- `categorie_id`
- `image` (méta / chemin)
- `created_at`, `updated_at`, `deleted_at`

---

### Interface publique
- Liste des catégories.
- Liste des produits par catégorie (pagination simple).
- Page détail produit.
- Recherche simple par nom de produit.
- Filtrage par catégorie.

---

### Validation & UX
- Validation côté serveur :
  - champs obligatoires
  - format du prix
  - stock ≥ 0
- Messages de succès / erreur dans l’interface admin.
- Logs simples pour le suivi des actions.

---

## Technologies utilisées

- **Framework** : Laravel (version stable)
- **Templates** : Blade
- **Base de données** : MySQL / MariaDB
- **Authentification** : Laravel Breeze / UI
- **Frontend** : HTML, CSS, JavaScript (pas de SPA)
- **ORM** : Eloquent
- **Storage** : système de fichiers Laravel
- **Seeders & Factories** : pour les données de test

---

## Structure simplifiée

```
app/
├── Models/
│ ├── Category.php
│ └── Product.php
├── Http/
│ ├── Controllers/
│ │ ├── Admin/
│ │ └── Public/
resources/
├── views/
│ ├── admin/
│ ├── auth/
│ └── public/


database/
├── migrations/
├── seeders/
└── factories/
```

---

## Installation

1. Cloner le dépôt:
```bash
git clone https://github.com/votre-repo/tifawinsouk.git
cd tifawinsouk
```
2. Installer les dépendances:
```bash
composer install
npm install && npm run build
```
3. Configurer l’environnement:
```bash
cp .env.example .env
php artisan key:generate
```
4. Configurer la base de données dans .env
5. Lancer les migrations et seeders:
```
php artisan migrate --seed
```
6. Créer le lien de stockage:
```bash
php artisan storage:link
```
7. Lancer le serveur:
```bash
php artisan serve
```
## Licence
Projet à usage éducatif / interne.