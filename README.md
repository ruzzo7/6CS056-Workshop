# 6CS056 – Workshop 4 (Authentication & Authorization)

Extended the Training Institute MVC application with session-based authentication, user roles, Course ownership, shared Students, and Gate-based authorization.

## Features
- User registration, login (with Remember Me), and POST logout (`AuthController`)
- `guest` and `auth` middleware protecting `/login`, `/register`, `/logout`, `/courses`, and `/students`
- User `role` (`user` default, `admin` via `AdminSeeder`)
- Course ownership (`courses.user_id` foreign key) with `manage-course` Gate (`AppServiceProvider`)
- Shared Student CRUD accessible to all authenticated users

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

## Web Routes
| Method | URI | Middleware | Action |
| :--- | :--- | :--- | :--- |
| GET | `/` | public | Welcome page |
| GET/POST | `/register` | `guest` | Register user |
| GET/POST | `/login` | `guest` | Log in user |
| POST | `/logout` | `auth` | Log out user |
| Resource | `/courses` | `auth` + `manage-course` Gate | Course CRUD (owner/admin) |
| Resource | `/students` | `auth` | Student CRUD (shared) |
