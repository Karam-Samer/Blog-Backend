# Blog-Backend

A **Laravel** blog backend that serves both a JSON REST API (used by [Blog-Frontend](https://github.com/Karam-Samer/Blog-Frontend)) and server-rendered Blade pages.

## Features

- Posts CRUD with validation (`title`, `body` and `author_name` are required)
- **Soft deletes:** delete, restore and permanently delete (force delete)
- Paginated lists (10 per page), with an option to include trashed posts
- Two interfaces over the same model:
  - **JSON API** (`routes/api.php`) for the Angular front end
  - **Web pages** (`routes/web.php`) with Blade views: home, dashboard, add and edit
- Controllers split into API (`PostController`) and Web (`Web/…`)

## Tech stack

PHP 8.3+ · Laravel 13 · Eloquent ORM · Blade · Vite

## API

Prefix `/api/post`, all `POST`:

| Endpoint | Action |
|---|---|
| `/get` | List posts (`withTrashed`, `page`) |
| `/add` | Create a post |
| `/{id}/get` | Get one post |
| `/{id}/edit` | Update a post |
| `/{id}/delete` | Soft delete |
| `/{id}/restore` | Restore |
| `/{id}/force_delete` | Delete permanently |

## Setup

Requires PHP 8.3+, Composer and Node.js.

```bash
git clone https://github.com/Karam-Samer/Blog-Backend.git
cd Blog-Backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

`.env.example` uses SQLite by default. Change the `DB_*` values to use MySQL.

## Author

Karam Samer · [Portfolio](https://karamsamer.me) · [GitHub](https://github.com/Karam-Samer)
