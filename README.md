# Car Rental Management System

A modern Car Rental Management System built with **Laravel 11** and **Tailwind CSS**. Designed for serverless deployment on **Vercel**.

## 🚀 Requirements

- PHP 8.2 or higher
- Composer
- MySQL Database
- Node.js & NPM (Optional, if you want to compile assets manually. We are using CDN by default).

## 🛠️ Local Installation Guide

Follow these steps to run the project on your local machine:

1.  **Install Dependencies**
    ```bash
    composer install
    ```

2.  **Environment Setup**
    - Copy the example environment file:
      ```bash
      cp .env.example .env
      ```
    - Open `.env` and configure your database settings:
      ```ini
      DB_CONNECTION=mysql
      DB_HOST=127.0.0.1
      DB_PORT=3306
      DB_DATABASE=rental_mobil
      DB_USERNAME=root
      DB_PASSWORD=
      ```

3.  **Generate App Key**
    ```bash
    php artisan key:generate
    ```

4.  **Database Migration**
    Create the tables in your database:
    ```bash
    php artisan migrate
    ```

5.  **Authentication Scaffolding**
    This project uses standard Laravel authentication routes. For Laravel 11 compatibility with `Auth::routes()`, install the UI package:
    ```bash
    composer require laravel/ui
    php artisan ui bootstrap --auth
    ```
    *Note: This might overwrite `layouts/app.blade.php`. If it does, discard the changes to that specific file to keep our custom design, or backup `resources/views/layouts/app.blade.php` before running this.*

6.  **Run the Application**
    Start the local development server:
    ```bash
    php artisan serve
    ```
    Access the app at: `http://127.0.0.1:8000`

## ☁️ Deployment to Vercel

This project is configured for Vercel out-of-the-box.

1.  **Push to GitHub/GitLab**: Upload this project setup to a repository.
2.  **Import to Vercel**:
    - Go to Vercel Dashboard -> Add New -> Project.
    - Select your repository.
3.  **Project Settings**:
    - **Framework Preset**: Vercel should auto-detect or select "Other".
    - **Build Command**: `composer install` (Optional, Vercel PHP runtime usually handles this).
    - **Output Directory**: `public`
4.  **Environment Variables**:
    - Add all your `.env` variables (APP_KEY, DB_HOST, etc.) to the Vercel Project Settings.
    - **Important**: You must use an external MySQL database (e.g., PlanetScale, Aiven, or Supabase) because Vercel does not host databases.

## 👤 Admin Setup (Manual)

To create an admin user, you can use `php artisan tinker`:

```bash
php artisan tinker
```

Then run:
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@rental.com',
    'password' => bcrypt('password123'),
    'is_admin' => true // Ensure you add this column or handle logic appropriately
]);
```
*Note: You may need to add an `is_admin` column to your update `users` migration if strict admin checking is needed.*
