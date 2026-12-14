# 6CS056 – Workshop 3 (REST API)

Extended the Training Institute MVC application with a **REST API** for Students and Courses using Laravel API resources, Form Requests, and proper HTTP status codes.

## Features
- Web MVC CRUD for `/students` and `/courses` (`routes/web.php`)
- API JSON CRUD for `/api/students` and `/api/courses` (`routes/api.php`)
- `StudentResource` and `CourseResource` for consistent JSON responses
- `Student/*` and `Course/*` Form Requests for validation (`422` on invalid input)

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
| GET | `/students/create` | Create form |
| POST | `/students` | Store |
| GET | `/students/{student}` | View |
| GET | `/students/{student}/edit` | Edit form |
| PUT/PATCH | `/students/{student}` | Update |
| DELETE | `/students/{student}` | Delete |

Same resource routes apply to `/courses`.

## API Routes
Include header `Accept: application/json` (and `Content-Type: application/json` for `POST`/`PUT`).

| Method | URI | Action | Status |
| :--- | :--- | :--- | :--- |
| GET | `/api/students` | List students | `200` |
| POST | `/api/students` | Create student | `201` |
| GET | `/api/students/{student}` | Show student | `200` |
| PUT/PATCH | `/api/students/{student}` | Update student | `200` |
| DELETE | `/api/students/{student}` | Delete student | `204` |

Same API routes apply to `/api/courses`.
