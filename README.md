# KFHI Child Management System

A Laravel web application for managing child and guardian records, program events, attendance, follow-ups, questionnaires, and operational reports.

## Features

- Dashboards for administrators, child officers, field officers, and enumerators.
- Child registration, profiles, guardian records, and configurable child information fields.
- QR code generation and scanning for child identification and event attendance.
- Event and program management, including enumerator invitations and attendance tracking.
- Questionnaires with configurable questions and recorded responses.
- Follow-up assignment, progress tracking, and activity history.
- Child, attendance, and follow-up reports with CSV export.

## Requirements

- PHP 8.2 or newer with PDO SQLite enabled for the default local setup.
- Composer.
- Node.js and npm.

The application uses Laravel 12. Composer and npm dependencies are defined in `composer.json` and `package.json`.

## Local setup

From the project directory, run:

```sh
composer run setup
```

The setup script installs PHP and JavaScript dependencies, creates `.env` if it does not exist, generates the application key, runs migrations, and builds frontend assets.

Start the development server:

```sh
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). The login page is at `/login`.

For subsequent frontend development, run the Vite development server in another terminal:

```sh
npm run dev
```

### Create the first administrator

The project does not provide a ready-to-use administrator login. After setup, create an account with the `admin` role using Tinker:

```sh
php artisan tinker
```

Then run this in the Tinker prompt, replacing the example password with a strong password:

```php
App\Models\User::create([
    'name' => 'System Administrator',
    'username' => 'admin',
    'email' => 'admin@example.com',
    'password' => 'replace-with-a-strong-password',
    'role' => 'admin',
    'status' => 'active',
]);
```

The model hashes the password when it is saved. Keep real account credentials out of source control.

### Database configuration

The example environment uses SQLite. Configure the database in `.env`, then run migrations:

```sh
php artisan migrate
```

Laravel's MySQL and MariaDB connections are also configured in `config/database.php`. Set the corresponding `DB_CONNECTION`, host, database, username, and password values in `.env` before migrating.

### Uploaded files

To serve files uploaded to Laravel's public storage disk locally, create the storage link:

```sh
php artisan storage:link
```

## Roles

| Role | Main area |
| --- | --- |
| `admin` | System dashboards, user management, children, guardians, events, follow-ups, and reports |
| `child_officer` | Child and guardian records, QR tools, follow-ups, and child reports |
| `field_officer` | Assigned child follow-ups and field visit updates |
| `enumerator` | Assigned events, attendance, questionnaire submissions, and submission history |

Administrators can create accounts for the staff roles in user management. Enumerators can also join an event using an invitation link.

## Tests

Run the automated test suite with:

```sh
php artisan test
```

Tests use an in-memory SQLite database as configured in `phpunit.xml`.

## Project structure

- `app/Http/Controllers`: request handling for dashboards and application workflows.
- `app/Models`: Eloquent models and relationships.
- `database/migrations`: database schema changes.
- `resources/views`: Blade pages and dashboard layouts.
- `routes/web.php`: application web routes.
- `tests/Feature`: feature and workflow tests.

## Deployment

This is a server-rendered Laravel application and requires a host that can run PHP and connect to a persistent database. GitHub Pages only serves static files and cannot run the Laravel application. Configure production environment variables and durable storage for uploaded files before deploying. Do not commit `.env`, credentials, or real child data.
