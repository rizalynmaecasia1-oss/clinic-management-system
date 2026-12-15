# Clinic Appointment Management System (Laravel 12)
Finals project — ITM 112 Information Assurance and Security 2.

## Features
Admin and Patient roles, registration/login, appointment CRUD (patients: own records only, admin: all), search/filter bar, file upload (referral / medical document).

## Local setup
```
composer install
copy .env.example .env
php artisan key:generate
type nul > database\database.sqlite
php artisan migrate --seed
php artisan serve
php artisan test
```

## Seeded test accounts
| Role | Email | Password |
|---|---|---|
| Admin | admin@clinic.test | Admin@Clinic2026! |
| Patient | patient1@clinic.test | Patient@Clinic2026! |
| Patient | patient2@clinic.test | Patient@Clinic2026! |

## Deploy (Render, Docker)
Set env vars: `APP_KEY` (from `php artisan key:generate --show`), `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `SESSION_SECURE_COOKIE=true`, `DB_CONNECTION=sqlite`.

Docs: `docs/DEFENSE_PATCH_LOG.md`, `docs/VAPT_REPORT.md`
