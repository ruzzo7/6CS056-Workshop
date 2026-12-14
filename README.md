# 6CS056 – Workshop 2 (MVC Refactor)

Refactored the Training Institute application into **Model–View–Controller (MVC)** architecture using resource controllers, Form Requests, Route Model Binding, model casts/accessors, and shared Blade layouts.

## Features
- `StudentController` and `CourseController` with Route Model Binding
- Dedicated Form Requests (`StoreStudentRequest`, `UpdateStudentRequest`, `StoreCourseRequest`, `UpdateCourseRequest`)
- `Student` date cast and `age` accessor; `Course` type casts
- Shared Blade layout (`layouts/app.blade.php`), error partial (`partials/errors.blade.php`), and named `route()` helpers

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
| GET | `/students` | List students (`students.index`) |
| GET | `/students/create` | Create form (`students.create`) |
| POST | `/students` | Store (`students.store`) |
| GET | `/students/{student}` | View (`students.show`) |
| GET | `/students/{student}/edit` | Edit form (`students.edit`) |
| PUT/PATCH | `/students/{student}` | Update (`students.update`) |
| DELETE | `/students/{student}` | Delete (`students.destroy`) |

Same resource routes apply to `/courses` (`courses.*`).
