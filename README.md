# Workshop 1 – Laravel CRUD

This Laravel application provides basic course and student management for a training institute.

## Features

- Student create, read, update, and delete operations
- Course database structure and model
- Server-side validation
- Blade views for student management
- SQLite database support

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in a browser.

## Testing

```bash
php artisan test
```
