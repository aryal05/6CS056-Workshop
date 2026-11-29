# Workshop 2 – Training Institute MVC

This Laravel MVC application manages courses and students for a training institute.

## Features

- Course create, read, update, and delete operations
- Student create, read, update, and delete operations
- Shared Blade layout and reusable form components
- Server-side validation
- Responsive course and student tables
- Automated controller tests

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
