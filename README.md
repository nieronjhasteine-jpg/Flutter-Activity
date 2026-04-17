# Food App Project - Setup and Run

This repository contains a Flutter frontend (`food_app`) and a Laravel backend (`flutter-laravel-api`).

## Prerequisites

- Flutter SDK installed and configured
- PHP 8.x installed
- Composer installed
- A web server / local development stack (XAMPP, Laravel Valet, etc.)
- SQLite or MySQL database for Laravel

## Backend Setup (Laravel)

1. Open a terminal and navigate to the backend folder:
   ```bash
   cd flutter-laravel-api
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Copy the environment file and configure database settings:
   ```bash
   cp .env.example .env
   ```

4. Generate an application key:
   ```bash
   php artisan key:generate
   ```

5. Configure your database in `.env`.

6. Run migrations:
   ```bash
   php artisan migrate
   ```

7. Start the backend server:
   ```bash
   php artisan serve
   ```

## Frontend Setup (Flutter)

1. Open a terminal and navigate to the Flutter app folder:
   ```bash
   cd food_app
   ```

2. Install Flutter dependencies:
   ```bash
   flutter pub get
   ```

3. Run the Flutter app:
   ```bash
   flutter run
   ```

## Notes

- The Flutter app should communicate with the Laravel API using the backend server URL.
- Ensure the backend server is running before logging in or registering.
- If you need to update API endpoints or tokens, change the backend URL in the Flutter code.

## Deliverable

- This file is the second README for repository setup and startup instructions.
