# Workshop 4 – Training Institute

This Laravel application manages courses and students for a training institute. It extends the Workshop 2 MVC application with authentication, authorization, course ownership, and administrator access.

## Features

- User registration, login, and logout
- Protected course and student routes
- User and administrator roles
- Private course ownership for regular users
- Full course access for administrators
- Shared student records for authenticated users
- Course fees stored and displayed in NPR
- Automated feature tests for authentication and authorization

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in a browser.

## Administrator Account

```text
Email: admin@example.com
Password: Admin@123
```

## Testing

```bash
php artisan test
```

The testing report is available in `docs/Workshop4_Testing_Report.docx`.
