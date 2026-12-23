# Leave delegation / تفويض الموافقات

Laravel 13 application with Blade views and SQLite.

## Run / التشغيل

```powershell
Set-Location leave-delegation
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File -Force
npm install
npm run build
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Open http://127.0.0.1:8000. Demo accounts: `ahmed@example.test`, `sarah@example.test`, `khalid@example.test`; password for each: `password`. Use these accounts only for local review.

Run these commands from the project directory with PHP 8.3 or newer, Composer, and Node.js installed. `migrate --seed` is for a new database. To reset an existing demo database and remove its data, run `php artisan migrate:fresh --seed` explicitly.

## Date test / اختبار التواريخ

The seeded delegation is Ahmed to Sarah, from 2027-01-10 through 2027-01-14. The return date is 2027-01-15, when access ends. Set `TEST_DATE` before starting the server to test a date without changing the system clock:

```powershell
$env:TEST_DATE='2027-01-10'
php artisan serve --host=127.0.0.1 --port=8000
```

Restart the server with `2027-01-09`, `2027-01-14`, or `2027-01-15` to check before, last active day, and return day. Sign in as Sarah. Mona's request and decision buttons appear only on active dates. Ahmed sees Mona's request on every date. Khalid never sees it. Remove `TEST_DATE` to use the actual date. Do not set `TEST_DATE` in production.

Run automated tests with `php artisan test --compact`.

Screenshots and the three-page PDF are in `leave-delegation/output/`: PNG images in `screenshots/` and `pdf/delegation-screenshots.pdf`.
