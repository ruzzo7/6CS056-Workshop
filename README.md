# 6CS056 – Tutorial 2 (Contact Management MVC)

Contact Management application built with Laravel MVC, `ContactController`, `Route::resource()`, and Blade layouts.

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Web Routes
| Method | URI | Action |
| :--- | :--- | :--- |
| GET | `/contacts` | List contacts |
| GET | `/contacts/create` | Create contact form |
| POST | `/contacts` | Store contact |
| GET | `/contacts/{contact}` | View contact |
| GET | `/contacts/{contact}/edit` | Edit contact form |
| PUT/PATCH | `/contacts/{contact}` | Update contact |
| DELETE | `/contacts/{contact}` | Delete contact |
