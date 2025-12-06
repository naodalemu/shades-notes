# Shades — Notes App

A lightweight notes app built with Laravel for personal organization, and sharing.

## Features

- Note manipulation
- Team sharing (for Notes)
- Advanced search (for Notes)
- Profile avatars via Dicebear (seed + style)
- Subscription / billing integration (Lemon Squeezy)

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL or another supported database
- The following environment variables configured in `.env`:
  - APP_URL, DB_*, SESSION_DRIVER, LEMON_SQUEEZY_* and VARIANT IDs
  - Look inside Lemon Squeezy for laravel documentaion for more on that.

## Local setup (Windows)

1. Clone repository and enter folder
2. Install PHP dependencies
   ```powershell
   composer install
   ```
3. Copy environment file and generate app key
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
4. Configure `.env` database settings, then run migrations
   ```powershell
   php artisan migrate
   ```
5. Install frontend dependencies and build (dev)
   ```powershell
   npm install
   npm run dev
   ```
6. Serve the app
   ```powershell
   php artisan serve
   ```
   Open the URL shown by the command (default: http://127.0.0.1:8000)

## Common tasks

- Run tests:
  ```powershell
  php artisan test
  ```
- Run queued jobs (local):
  ```powershell
  php artisan queue:work
  ```

## Configuration notes

- Avatar seeds/styles are stored on `users.profile_word` and `users.profile_style`.
- Subscription plan variant IDs live in `.env` as `VARIANT_ID_*`.
- Sessions default to `database` in `.env.example`; ensure the session table exists if using that driver.

## Contributing

- Follow PSR-12 and run `composer test` / `php artisan pint` before submitting PRs.
- Report bugs or feature requests via issues.