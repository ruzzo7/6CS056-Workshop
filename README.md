# 6CS056 – Workshop 1

Laravel CRUD application for managing **Students** and **Courses** using closure routes, Eloquent models, MySQL migrations, and Blade views.

## Features
- Student CRUD (`/students`) with validation (`name`, unique `email`, `phone`, `address`, `date_of_birth`)
- Course CRUD (`/courses`) with validation (`name`, `description`, `duration`, `fee`, `difficulty`, `is_active`)
- CSRF protection and session flash messages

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
| GET | `/students` | List students |
| GET | `/students/create` | Create student form |
| POST | `/students` | Store student |
| GET | `/students/{id}` | View student |
| GET | `/students/{id}/edit` | Edit student form |
| PUT | `/students/{id}` | Update student |
| DELETE | `/students/{id}` | Delete student |

Same route structure applies to `/courses`.
