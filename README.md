# Studio Nova

Site vitrine Laravel 11 en français, composé de trois pages : accueil, à propos et contact.

## Développement local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Déploiement sur Render

Le dépôt inclut un `Dockerfile` et un `render.yaml`. Dans Render, choisissez **New > Blueprint**, connectez `noahdibantsa-svg/Site-laravel`, puis lancez le déploiement. Render génère la variable `APP_KEY` via le Blueprint.

Les pages sont accessibles sur `/`, `/a-propos` et `/contact`. La route `/up` sert de vérification de santé.
