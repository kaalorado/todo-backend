<!-- <p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). -->


# Todo App Backend API

A secure RESTful Todo List API built with Laravel and MySQL. The application provides user authentication using Laravel Sanctum and allows authenticated users to manage their personal tasks.

## Overview

This project was developed with a backend-first approach, focusing on API design, authentication, authorization, database relationships, and secure task management.

A separate frontend client built with jQuery consumes the API endpoints.

## Features

### Authentication

* User Registration
* User Login
* Laravel Sanctum Token Authentication
* Protected API Routes

### Task Management

* Create Tasks
* View Personal Tasks
* View Single Task
* Update Tasks
* Delete Tasks
* Toggle Task Completion Status

### Security

* Password Hashing
* Token-Based Authentication
* Route Protection with Sanctum Middleware
* User-Specific Task Ownership
* Authorization Checks to Prevent Access to Other Users' Tasks

## Tech Stack

### Backend

* PHP 8+
* Laravel
* Laravel Sanctum
* MySQL

### Frontend

* HTML
* CSS
* JavaScript
* jQuery

## Database Structure

### Users Table

| Column            |
| ----------------- |
| id                |
| name              |
| email             |
| password          |
| email_verified_at |
| remember_token    |
| timestamps        |

### Tasks Table

| Column       |
| ------------ |
| id           |
| user_id      |
| title        |
| description  |
| is_completed |
| timestamps   |

## Relationships

User has many Tasks

Task belongs to User

This relationship ensures that authenticated users can only access and manage their own tasks.

## API Endpoints

### Authentication

| Method | Endpoint      | Description         |
| ------ | ------------- | ------------------- |
| POST   | /api/register | Register a new user |
| POST   | /api/login    | Login user          |

### Tasks (Protected)

| Method | Endpoint               | Description                                   |
| ------ | ---------------------- | --------------------------------------------- |
| GET    | /api/tasks             | Get all tasks belonging to authenticated user |
| POST   | /api/tasks             | Create task                                   |
| GET    | /api/tasks/{id}        | Get single task                               |
| PUT    | /api/tasks/{id}        | Update task                                   |
| DELETE | /api/tasks/{id}        | Delete task                                   |
| PATCH  | /api/tasks/{id}/toggle | Toggle task completion status                 |

## Authentication Example

Include the generated Sanctum token in the Authorization header:

Authorization: Bearer YOUR_TOKEN

## Installation

### Clone Repository

```bash
git clone https://github.com/kaalorado/todo-backend.git
cd todo-backend
```

### Install Dependencies

```bash
composer install
```

### Create Environment File

```bash
cp .env.example .env
```

### Generate Application Key

```bash
php artisan key:generate
```

### Configure Database

Update the database credentials in your .env file.

### Run Migrations

```bash
php artisan migrate
```

### Start Development Server

```bash
php artisan serve
```

## Sample JSON Response

```json
{
  "status": "success",
  "message": "Task created successfully",
  "data": {
    "id": 1,
    "title": "Learn Laravel Sanctum",
    "description": "Implement authentication",
    "is_completed": false
  }
}
```

## Future Improvements

* Form Request Validation
* API Versioning
* Automated Testing
* Email Verification

## Author

Aderibole Bolade Ayodeji

Backend Developer focused on building secure and scalable RESTful APIs using Laravel and MySQL.
