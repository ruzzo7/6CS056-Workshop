# 6CS056 – Tutorial 6 (Tailwind CSS Styling)

Styled the Contact Management RIA application with **Tailwind CSS v4** and **Laravel Vite**, replacing the HTML table with a responsive card grid while preserving debounced search, `AbortController`, AJAX pagination, and the delete confirmation modal.

## Features
- Tailwind CSS v4 loaded via `@vite(['resources/css/app.css', 'resources/js/app.js'])`
- Responsive sidebar layout (`layouts/app.blade.php` + `components/navigation.blade.php`)
- Reusable `<x-contact-card>` component (`components/contact-card.blade.php`)
- Responsive 1/2/3-column card grid (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3`) in `contacts/index.blade.php` and `public/js/contacts.js`

## Setup
```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Web & AJAX Routes
| Method | URI | Middleware | Action |
| :--- | :--- | :--- | :--- |
| GET/POST | `/register`, `/login` | `guest` | Authentication |
| POST | `/logout` | `auth` | Log out |
| Resource | `/contacts` | `auth` | Contact CRUD (HTML + AJAX JSON) |
| GET | `/contacts/{contact}/delete` | `auth` | Delete confirmation modal HTML |
