<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# 🚀 Guide d'Implémentation Laravel

## Table des matières

1. [Configuration du projet](#1-configuration-du-projet)
2. [Création des migrations](#2-création-des-migrations-tables)
3. [Création des modèles](#3-création-des-modèles)
4. [Création des contrôleurs](#4-création-des-contrôleurs)
5. [Définition des routes](#5-définir-les-routes)
6. [Validation des données](#6-création-des-form-requests-validation)
7. [Création des vues](#7-vues-si-projet-web-avec-blade)
8. [Génération de données de test](#8-optionnel-seeder--factory-jeu-de-données)

---

## 1️⃣ Configuration du projet

### Créer un projet

```bash
laravel new nom_du_projet
# ou
composer create-project laravel/laravel nom_du_projet
```

### Configurer la base de données

Modifiez le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_la_base
DB_USERNAME=root
DB_PASSWORD=
```

---

## 2️⃣ Création des migrations (tables)

### Générer une migration

```bash
php artisan make:migration create_nom_table --create=nom_table
```

### Exemple de migration

```php
Schema::create('produits', function (Blueprint $table) {
    $table->id();
    $table->string('nom');
    $table->text('description');
    $table->integer('prix');
    $table->timestamps();
});
```

### Exécuter les migrations

```bash
php artisan migrate
```

---

## 3️⃣ Création des modèles

### Générer un modèle

```bash
php artisan make:model Produit
```

### Exemple de modèle

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = ['nom', 'description', 'prix'];
}
```

---

## 4️⃣ Création des contrôleurs

### Générer un contrôleur

```bash
php artisan make:controller ProduitController
```

### Exemple de contrôleur

```php
namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        return Produit::all();
    }

    public function store(Request $request)
    {
        return Produit::create($request->all());
    }
}
```

---

## 5️⃣ Définir les routes

### Fichier de routes

Dans `routes/web.php` (web) ou `routes/api.php` (API) :

```php
use App\Http\Controllers\ProduitController;

// Routes API
Route::get('/produits', [ProduitController::class, 'index']);
Route::post('/produits', [ProduitController::class, 'store']);
Route::get('/produits/{id}', [ProduitController::class, 'show']);
Route::put('/produits/{id}', [ProduitController::class, 'update']);
Route::delete('/produits/{id}', [ProduitController::class, 'destroy']);
```

---

## 6️⃣ Création des Form Requests (validation)

### Générer une Form Request

```bash
php artisan make:request ProduitRequest
```

### Exemple de validation

```php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProduitRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0',
        ];
    }
}
```

---

## 7️⃣ Vues (si projet web avec Blade)

### Créer une vue

Créez un fichier dans `resources/views/produits/index.blade.php` :

```blade
<!DOCTYPE html>
<html>
<head>
    <title>Liste des produits</title>
</head>
<body>
    <h1>Liste des produits</h1>
    
    @foreach($produits as $produit)
        <div>
            <h2>{{ $produit->nom }}</h2>
            <p>{{ $produit->description }}</p>
            <p>Prix: {{ $produit->prix }} €</p>
        </div>
    @endforeach
</body>
</html>
```

---

## 8️⃣ (Optionnel) Seeder & Factory (jeu de données)

### Créer un seeder

```bash
php artisan make:seeder ProduitSeeder
```

### Créer une factory

```bash
php artisan make:factory ProduitFactory --model=Produit
```

### Exemple de factory

```php
// database/factories/ProduitFactory.php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition()
    {
        return [
            'nom' => $this->faker->word,
            'description' => $this->faker->sentence,
            'prix' => $this->faker->randomFloat(2, 10, 1000),
        ];
    }
}
```

### Exécuter les seeders

```bash
php artisan db:seed --class=ProduitSeeder
```

---

## 📋 Résumé des commandes essentielles

| Commande | Description |
|----------|-------------|
| `php artisan serve` | Lancer le serveur de développement |
| `php artisan make:model Nom -m` | Créer un modèle avec sa migration |
| `php artisan make:controller NomController --resource` | Créer un contrôleur CRUD |
| `php artisan migrate` | Exécuter les migrations |
| `php artisan migrate:refresh --seed` | Réinitialiser la base avec les seeders |
| `php artisan make:request NomRequest` | Créer une classe de validation |
| `php artisan make:seeder NomSeeder` | Créer un seeder |
| `php artisan make:factory NomFactory` | Créer une factory |

---

## 📚 Ressources utiles

- [Documentation Laravel](https://laravel.com/docs)
- [Laravel Collective](https://laravelcollective.com/) - Composants HTML et formulaires
- [Laravel Debugbar](https://github.com/barryvdh/laravel-debugbar) - Outils de débogage

---

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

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
