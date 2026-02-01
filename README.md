<<<<<<< HEAD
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
=======
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
>>>>>>> 1f91f53 (feat:auth with breeze library)
