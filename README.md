# Salon Management System

A multi-role Laravel application for salon operations, customer bookings, product sales, billing, feedback, leave management, and AI-assisted AR consultations.

## Tech Stack

- Backend: `PHP 8.3`, `Laravel 13`
- Frontend: `Blade`, `Tailwind CSS`, `Alpine.js`, `Vite`
- Database: MySQL-compatible relational database (configured via `.env`)

## Core User Roles

- Admin: full operational control (customers, staff, services, inventory, billing, approvals, insights).
- Staff: appointment execution, leave/feedback management, AI processing workflows.
- Customer: profile, booking, cart/checkout, purchases, bills, feedback, AI consultation features.

## Feature Modules

- Authentication and role-based routing.
- Appointment booking and status management.
- Services, service categories, inventory, brands, and item categories.
- Cart, checkout, purchases, and billing.
- Feedback workflows for customer/staff/admin.
- Leave request and approval pipeline.
- AI modules:
  - AR consultations

## Project Structure

- `app/Http/Controllers`: request handling per role and module.
- `app/Models`: Eloquent models and relationships.
- `app/Services`: service-layer integrations (example: Gemini/AI service).
- `database/migrations`: schema and table setup.
- `resources/views`: Blade templates grouped by role (`admin`, `staff`, `customer`) and shared components/layouts.
- `resources/css` and `resources/js`: Tailwind and frontend entry points.
- `routes/web.php`: all public/auth/role route definitions.

## Local Setup

### 1) Clone and install dependencies

```bash
git clone <your-repo-url>
cd salon-management
composer install
npm install
```

### 2) Environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

Update required values in `.env` (at minimum):

- `APP_NAME`, `APP_URL`
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- Mail, queue, and any third-party service keys used by your environment
- AI provider key(s) if AR consultation features are enabled

### 3) Database setup

```bash
php artisan migrate
```

If your team uses seeders, run:

```bash
php artisan db:seed
```

### 4) Run the app

Development (all watchers):

```bash
composer run dev
```

Or run manually in separate terminals:

```bash
php artisan serve
npm run dev
```

Production frontend build:

```bash
npm run build
```

## Useful Commands

- Run tests: `composer test` or `php artisan test`
- Clear config cache: `php artisan config:clear`
- Clear app caches: `php artisan optimize:clear`
- Inspect routes: `php artisan route:list`

## Routing Overview

Route definitions live in `routes/web.php`:

- Public: `/`, `/about`
- Auth: `/login`, `/register`, `/logout`
- Shared role dispatch: `/dashboard`
- Role groups:
  - `/admin/*`
  - `/customer/*`
  - `/staff/*`

Access control uses custom middleware:

- `AuthMiddleware`
- `RoleMiddleware`

## UI/UX Design Standards

The project uses a soft-glass design system and responsive-first layout approach:

- shared layout shell in `resources/views/layouts/app.blade.php`
- shared navigation/footer in `resources/views/components`
- reusable UI components in `resources/views/components/ui`
- global visual tokens and utility classes in `resources/css/app.css`

Theme support:

- User-facing Light/Dark mode toggle is available in the navbar.
- Theme preference is persisted in `localStorage`.
- Dark mode is class-based (`darkMode: 'class'`) and rooted on `<html>`.

Kenya localization:

- `tbl_district` is seeded with all 47 Kenyan counties.
- Registration UI uses county wording while preserving DB compatibility (`Dis_id` / `tbl_district`).

Guidelines for new pages:

- keep content centered via shared containers
- prioritize mobile-first breakpoints
- avoid horizontal overflow
- use shared button/panel/header component styles before creating one-off patterns

## Troubleshooting

- Blank styles/scripts:
  - run `npm install`
  - run `npm run dev` (or `npm run build` for prod)
- Migration failures:
  - verify DB credentials in `.env`
  - ensure DB server is running and accessible
- Unauthorized role access:
  - verify session role state and middleware assignments in `routes/web.php`
- AI module not responding:
  - confirm API key configuration in `.env`
  - inspect app logs: `storage/logs/laravel.log`

## Contribution Notes

- Keep role boundaries explicit in controllers and routes.
- Reuse shared Blade components for consistency.
- Run tests and build assets before merging.
- Update this README when adding modules, env variables, or onboarding steps.
