# Task Management

A small Laravel 11+ application for managing tasks. Tasks belong to a project, can be created, edited and deleted, and are reordered by drag and drop. The priority of a task is its position in the list: #1 is at the top, #2 comes next, and so on. Priorities are kept per project and are saved to MySQL whenever you drop a task in a new place.

Use the project dropdown to see only the tasks of one project.

## Requirements

- PHP 8.3 or newer (with the `pdo_mysql` extension)
- Composer
- MySQL 8 or MariaDB 10.6+
- Node.js 20+ and npm

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty database and make sure the `DB_*` values in `.env` match your MySQL server. The defaults are:

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

```bash
mysql -u root -e "CREATE DATABASE task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate
npm install
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. The app starts empty. Use the "New project" box on the page to add your first project, then add tasks to it.

## How this project was created

These commands create the same project structure from scratch, in case you want to recreate it.

```bash
# 1. Create a new Laravel project (needs Composer and PHP 8.3+)
composer create-project laravel/laravel task-management
cd task-management

# 2. Drag and drop library (used in resources/js/app.js)
npm install sortablejs

# 3. Models with their migrations and factories
php artisan make:model Project -mf
php artisan make:model Task -mf

# 4. Controllers
php artisan make:controller TaskController --resource
php artisan make:controller ProjectController
php artisan make:controller TaskReorderController --invokable

# 5. Form requests (validation)
php artisan make:request StoreTaskRequest
php artisan make:request UpdateTaskRequest
php artisan make:request StoreProjectRequest
php artisan make:request ReorderTasksRequest

# 6. Tests
php artisan make:test TaskTest
```

After creating the files, set the database values in `.env`, then run `php artisan migrate` and `npm run build`.

## Useful commands

| Command | What it does |
| --- | --- |
| `php artisan serve` | Starts the app at http://127.0.0.1:8000 |
| `npm run dev` | Starts Vite for development, rebuilding CSS and JS as you edit |
| `npm run build` | Builds the CSS and JS for production into `public/build` |
| `php artisan migrate` | Creates any missing database tables |
| `php artisan migrate:fresh` | Drops every table and recreates them (deletes all data) |
| `php artisan route:list` | Lists all routes of the app |
| `php artisan test` | Runs the test suite |
| `php artisan optimize:clear` | Clears the cached config, routes and views |

## Running the tests

```bash
php artisan test
```

The tests run against an in-memory SQLite database, so they do not touch your MySQL data.

## Deploying

1. Copy the project to the server and run `composer install --no-dev --optimize-autoloader`.
2. Create `.env` from `.env.example`, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` and the database credentials, then run `php artisan key:generate`.
3. Run `php artisan migrate --force`.
4. Build the assets with `npm install && npm run build` (or upload the `public/build` folder).
5. Point the web server's document root at the `public` directory.
6. Cache the configuration and routes with `php artisan optimize`.
