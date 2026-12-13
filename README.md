# REM Invest

Private investor portal for REM (Skopje). Student hackathon project by Brainster Next.
**All projects, people, figures and returns are invented demo data. Photos are AI-generated illustrations.**

Laravel 12 · Blade · plain CSS · vanilla JavaScript · SQLite. No npm, no build step.

## Run it

You need PHP 8.2 or newer (extensions: pdo_sqlite, mbstring, xml, curl; gd only for `tools/photo.php`) and Composer.

```bash
bash setup.sh        # install, .env, key, database, demo data, prints passwords + invitation link
php artisan serve    # http://127.0.0.1:8000/login
```

**MAMP on a Mac:** if the terminal finds an older PHP, put MAMP's first (use the version folder you have):

```bash
export PATH="/Applications/MAMP/bin/php/php8.3.14/bin:$PATH"
```

Start over at any time (deletes all data): `php artisan migrate:fresh --seed`

## Demo accounts

Password for all joined accounts: `Demo-REM-2026`

| E-mail | What it shows |
|---|---|
| admin@reminvest.test | Admin panel |
| elena@reminvest.test | Approved and pending request, two capital additions |
| bojan@reminvest.test | Nothing placed, one declined request |
| stefan@reminvest.test | Disabled account, cannot log in |
| ivana@reminvest.test | Invited, not joined. `setup.sh` prints her link |

## How the flow works

1. REM and an investor agree on capital outside the app.
2. An admin creates the account with that amount. There is no sign-up.
3. An invitation link is e-mailed (in the demo it is shown on screen and written to `storage/logs/laravel.log`).
4. The investor chooses a password. The link then stops working.
5. They pick projects and type an amount for each. **No money moves.**
6. An admin approves or declines, with an optional note. Declined or cancelled money is free again.
7. "Add capital" raises the free amount. Every addition is stored and listed.

`free = capital - (pending + approved)`. The server checks it inside an immediate SQLite transaction, so two
simultaneous requests cannot spend the same money. When a pending request is edited, its own total is not counted.

## Where everything lives

| What | Where |
|---|---|
| Money rules | `app/Services/InvestmentService.php`, `BudgetService.php`, `CapitalService.php` |
| Invitations | `app/Services/InvitationService.php` (only a hash of the token is stored) |
| Charts and totals | `app/Services/PortfolioService.php` |
| Money and date formats | `app/Support/Format.php`, mirrored in `public/js/money.js` |
| Portal routes | `routes/web.php` (public website: `routes/site.php`) |
| Views | `resources/views/` (`investor/`, `admin/`, `auth/`, `components/`) |
| All text | `lang/mk/app.php`, `lang/en/app.php` |
| Colours, shadows, radius | `public/css/tokens.css` |
| Scripts | `public/js/` |
| Demo data | `database/seeders/` (projects in `data/projects.php`) |
| Database schema | `database/migrations/` |

## Access control

- Guests see only `/` , `/login`, `/invitation/{token}` and the language switch.
- Investors see only their own data. Someone else's request id returns 404. Every `/admin` route returns 403.
- `role`, `is_active` and `capital_cents` cannot be mass-assigned.
- Login is limited to 5 failed tries per e-mail and address. Disabling an account ends its sessions.
- Admin actions are written to `audit_logs` and shown under the accounts table.

## Checks

```bash
php artisan test         # feature tests
php artisan lang:check   # fails if a text is missing in Macedonian or English
```

## Swapping photos

Files are in `public/images/projects/`, named after the project slug. Replace them all from one photo with:

```bash
php tools/photo.php path/to/photo.jpg kozle-house          # main, card, thumbnail
php tools/photo.php path/to/old.jpg karposh-suite before   # "before" picture
php tools/photo.php path/to/more.jpg kozle-house 2         # extra picture
```

The login screen uses `vodno-villas.jpg`. Which projects have a before or extra picture is set in
`database/seeders/data/projects.php`; after editing it run `php artisan db:seed --class=CatalogSeeder`.

## Connecting real e-mail

Edit `.env`, then run `php artisan config:clear`:

```ini
APP_URL=https://invest.your-domain.mk
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS="invest@your-domain.mk"
```

The invitation is sent in the language the admin is using. Never commit `.env`.

## Putting it on a server

Do **not** run `setup.sh` there: the demo passwords are public. Instead, with `APP_ENV=production`,
`APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, HTTPS, and the web root set to `public/`:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --class=CatalogSeeder --force        # demo projects only, no accounts
php artisan rem:admin you@your-domain.mk "Your Name"     # e-mails the first admin invitation
```

## Before real investors use it

Not built yet: "forgot password", expiry of invitation links, two-step login, backups.
The brief also requires verified figures, a documented calculation method and legal review of any investment offering.

---
Built by Brainster Next students.
