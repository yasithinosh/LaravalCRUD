# Laravel CRUD Project - Posts Manager

A simple, modern CRUD (Create, Read, Update, Delete) application built with Laravel 11. This project demonstrates how to manage "Posts" using an SQLite database and Vanilla CSS for a premium user experience.

## Features

- **Eloquent ORM**: Efficient database management with the `Post` model.
- **SQLite Database**: Lightweight and portable database setup (stored in `database/database.sqlite`).
- **Modern UI**: Custom Blade templates with a focus on typography (Inter font) and a clean, responsive layout.
- **Resource Routing**: Standardized RESTful routes for all CRUD operations.
- **Flash Messaging**: User feedback for actions like creating, updating, or deleting posts.

## Prerequisites

- **PHP**: ^8.2 (Provided via XAMPP)
- **Composer**: Dependency manager for PHP (a portable `composer.phar` is included in the root).
- **Web Server**: Apache and MySQL (Run via XAMPP, though migrations use SQLite).

## Setup & How to Run

1.  **Open your terminal** in the project directory: `d:\1 PROJECT\01WEB\LaravalCRUD`
2.  **Start the Development Server**:
    Run the following command using the XAMPP PHP path:
    ```bash
    C:\xampp\php\php.exe artisan serve
    ```
3.  **Access the Application**:
    Open your browser and navigate to: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## Key Project Files

- `app/Http/Controllers/PostController.php`: Contains the logic for the CRUD operations.
- `app/Models/Post.php`: Defines the `Post` model and its mass-assignable fields (`title`, `content`).
- `database/migrations/`: Contains the migration file that defines the `posts` table structure.
- `resources/views/layout.blade.php`: The main layout file containing the global CSS and navigation structure.
- `resources/views/posts/`: Contains individual Blade templates for `index`, `create`, `edit`, and `show` actions.
- `routes/web.php`: Defines the application's URL routes and connects them to the controller.

## Styling & Design
The project uses **Vanilla CSS** located within `layout.blade.php`. It follows modern design principles:
- **HSL tailored colors** and smooth transitions.
- **Inter Google Font** for a premium feel.
- **Glassmorphism-inspired cards** and subtle micro-animations.

---
Created as a guide for building simple CRUD applications with Laravel.
