# Alec's Portfolio
Laravel Vue Starter Kit (Inertia, Vue), FormKit and PostgreSQL.

## Setup
1. Create a PostgreSQL database named `portfolio`.
2. Run `composer install` and `npm install`.
3. Copy `.env.example` to `.env`. Set `DB_CONNECTION=pgsql`, the other `DB_` values and `OWNER_EMAIL`.
4. Run `php artisan key:generate` and `php artisan migrate`.
5. Run `composer run dev` and open http://localhost:8000.

## Demo owner account
Register at `/register` using the `OWNER_EMAIL` address. To verify it locally, run `php artisan tinker`, then:
`App\Models\User::where('email', 'YOUR_EMAIL')->first()->markEmailAsVerified();`

## Screenshots
![Public portfolio](screenshots/portfolio.png)
![Dashboard](screenshots/dashboard.png)

## Browser checks
| Check | Result |
|---|---|
| Add, edit, delete show after refresh | | ✓
| No title shows an error, saves nothing | | ✓
| Signed-out visitor is asked to sign in | | ✓
| Non-owner is denied | | ✓
| Phone and desktop layouts usable | | ✓