# 6CS056 – Workshop 5 (Course Search & Student Pagination)

Added asynchronous Fetch-based search for Courses and server-side pagination + search for Students with debouncing and `AbortController`.

## Features
- **Course Search**: `GET /courses/search` returning JSON scoped by user ownership (admins search all courses), with 300ms debouncing and `AbortController`
- **Student Data & Pagination**: `StudentController@index` renders the view; `GET /students/data` returns paginated JSON (`students`, `current_page`, `last_page`) using `skip()`/`take()`
- **Frontend Controls**: Previous/Next pagination buttons, page indicator, debounced search resetting to page 1, and error handling

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

## Web & Fetch Routes
| Method | URI | Middleware | Action |
| :--- | :--- | :--- | :--- |
| GET | `/` | public | Welcome page |
| GET/POST | `/register`, `/login` | `guest` | Authentication |
| POST | `/logout` | `auth` | Log out |
| GET | `/courses/search` | `auth` | Search courses (JSON) |
| Resource | `/courses` | `auth` + `manage-course` Gate | Course CRUD |
| GET | `/students/data` | `auth` | Paginated/searched students (JSON) |
| Resource | `/students` | `auth` | Student CRUD |
