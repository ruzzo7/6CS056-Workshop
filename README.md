# 6CS056 – Tutorial 4 (Authentication & Authorization)

Added session-based authentication (register, login with Remember Me, logout) and Gate-based authorization (`access-admin`, `manage-contact`) to the Contact Management application.

## Features
- User registration, login (with Remember Me), and logout (`AuthController`)
- `guest` and `auth` middleware route protection
- `User`–`Contact` relationship (`user_id` foreign key) and user `role` column
- Gates in `AppServiceProvider` so users manage only their own contacts while admins can view and manage all contacts

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Web Routes
| Method | URI | Middleware | Action |
| :--- | :--- | :--- | :--- |
| GET/POST | `/register` | `guest` | Register user |
| GET/POST | `/login` | `guest` | Log in user |
| POST | `/logout` | `auth` | Log out user |
| Resource | `/contacts` | `auth` | Contact CRUD |
