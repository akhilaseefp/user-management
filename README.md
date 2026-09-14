# User Management API

A RESTful **user management API** built with **Laravel 12**. It demonstrates a layered architecture (Service → Business Object → Data Access Object) with caching on top of Eloquent.

## Tech Stack
- **Language:** PHP 8.2
- **Framework:** Laravel 12
- **Database:** MySQL (schema in `user_management.sql`)
- **Auth:** **None configured** — all user endpoints are openly accessible (no auth middleware)
- **Cache:** Laravel cache (defaults to the `database` driver via `CACHE_STORE`)

## What It Does
Provides full CRUD operations on **users** over a JSON API:
- `GET  /api/users` — list all users
- `GET  /api/users/{id}` — fetch a single user
- `POST /api/users` — create a user
- `PUT  /api/users/{id}` — update a user

## How It Works — Layered Architecture
The code follows a four-layer pattern that separates business rules from data access:

1. **`UserController`** (API layer) — receives HTTP requests, validates input, calls the service, returns JSON.
2. **`UserService`** (service layer) — wraps calls in cache (`Cache::remember` with a 60-second TTL). On create/update it invalidates the relevant cache keys.
3. **`UserBO`** (business-object layer) — enforces business rules. Currently it hashes the password with `Hash::make()` before persisting.
4. **`UserDAO`** (data-access layer) — thin wrapper around the Eloquent `User` model (`all()`, `find()`, `create()`, `update()`).

This means the API never touches Eloquent directly; every call goes through the service, which adds caching and lets business rules live in one place.

## Models
- **User** — standard Laravel user (`name`, `email`, `password`).

## Known Issues
- **No authentication** — despite the earlier README mentioning Sanctum, `laravel/sanctum` is not a dependency and no routes use auth middleware. All CRUD endpoints are publicly accessible.
- **Cache driver** — `config/cache.php` defaults to `database`, not `file` or `redis`. Set `CACHE_STORE` if you want a different driver.
- `StoreUserRequest` and `UpdateUserRequest` both have `authorize()` returning `true`, so they do not enforce authorization.

## File Structure
```
user-management/
├── app/
│   ├── BO/                      # UserBO, UserBOInterface
│   ├── DAO/                     # UserDAO, UserDAOInterface
│   ├── Http/Controllers/Api/UserController.php
│   ├── Services/                # UserService, UserServiceInterface
│   └── Models/User.php
├── routes/api.php               # REST endpoints under /api/users
└── user_management.sql          # Database schema
```

## Running
```bash
cd user-management
composer install
cp .env.example .env          # configure DB & cache
php artisan migrate
php artisan serve
```