# Eqramul Portfolio

The portfolio is now a Laravel 13 application.

**GitHub Pages URL:** https://eqramul8.github.io/eqramul.portfolio/

The original static page is preserved at the repository root for GitHub Pages.
This URL becomes live after GitHub Pages is enabled and the root is published.

GitHub Pages only hosts static files and cannot execute Laravel/PHP. To run
Laravel, deploy it on a PHP-capable host with the web document root set to
`public/`, then update `APP_URL` to that host's public URL. The Laravel-rendered
canonical URL is generated from `APP_URL`; the static page uses the GitHub Pages
URL above.

## Local development

Requirements: PHP 8.3+, Composer, and the PHP extensions required by Laravel.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open http://localhost:8000. Run the feature tests with:

```sh
php artisan test
```