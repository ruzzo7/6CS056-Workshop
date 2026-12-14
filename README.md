# 6CS056 – Tutorial 3 (Contact REST API)

Added a REST API for Contacts (`routes/api.php`) using `Api\ContactController`, `ContactResource`, and Form Requests (`StoreContactRequest`, `UpdateContactRequest`).

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## API Routes
Include header `Accept: application/json` (and `Content-Type: application/json` for `POST`/`PUT`).

| Method | URI | Action | Status |
| :--- | :--- | :--- | :--- |
| GET | `/api/contacts` | List contacts | `200` |
| POST | `/api/contacts` | Create contact | `201` |
| GET | `/api/contacts/{contact}` | Show contact | `200` |
| PUT/PATCH | `/api/contacts/{contact}` | Update contact | `200` |
| DELETE | `/api/contacts/{contact}` | Delete contact | `204` |
