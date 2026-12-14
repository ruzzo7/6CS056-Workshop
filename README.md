# 6CS056 – Tutorial 5 (RIA with Laravel & JS)

Added asynchronous JavaScript (`fetch`) interactions to the Contact Management application using Blade stacks, modal partials, debounced search with `AbortController`, and AJAX pagination.

## Features
- Blade `@stack('scripts')` and `@push('scripts')` with CSRF meta tag in `layouts/app.blade.php`
- Delete confirmation modal loaded asynchronously from `GET /contacts/{contact}/delete` and submitted via `fetch` (`DELETE /contacts/{contact}`)
- Debounced live search (300ms) using `AbortController` to cancel in-flight requests
- AJAX pagination updating the table and pagination links without page reloads

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Web & AJAX Routes
| Method | URI | Middleware | Action |
| :--- | :--- | :--- | :--- |
| GET/POST | `/register` | `guest` | Register user |
| GET/POST | `/login` | `guest` | Log in user |
| POST | `/logout` | `auth` | Log out user |
| Resource | `/contacts` | `auth` | Contact CRUD (HTML + AJAX JSON) |
| GET | `/contacts/{contact}/delete` | `auth` | Delete confirmation modal HTML |
