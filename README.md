<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Docker (Development)

1. Build and start containers:

```bash
docker compose up -d --build
```

2. Install dependencies and app key (first run only):

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
```

3. Run migrations and create storage symlink:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan storage:link
```

4. Seed demo data (aniversariantes + fundos):

```bash
docker compose exec app php artisan db:seed --class=BirthdayDemoSeeder
```

5. Useful reset command (drop all, migrate and seed again):

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Application URL: `http://localhost:8000`

## OpenAI Birthday Cards

1. Configure OpenAI key and logo path in `.env`:

```bash
OPENAI_API_KEY=your_key_here
GROUP_LOGO_PATH=assets/logo-grupo.jpg
OPENAI_IMAGE_MODEL=gpt-image-1.5
OPENAI_IMAGE_SIZE=1024x1024
OPENAI_IMAGE_QUALITY=medium
```

2. Put your group logo in:

`storage/app/public/assets/logo-grupo.jpg`

3. Ensure queue worker is running (already in docker-compose):

```bash
docker compose ps
```

4. Generate cards for today:

```bash
docker compose exec app php artisan birthday:generate-placeholder-photos
docker compose exec app php artisan birthday:generate-cards
```

5. Generate cards for a specific date (example: 2026-04-17):

```bash
docker compose exec app php artisan birthday:generate-cards --date=2026-04-17
```

6. Generate synchronously (debug mode):

```bash
docker compose exec app php artisan birthday:generate-cards --date=2026-04-17 --sync
```

7. API endpoint (list generated cards):

`GET /api/aniversarios/hoje`

8. API endpoint with explicit date:

`GET /api/aniversarios/hoje?date=2026-04-17`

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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
