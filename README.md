# cyberLenin — Laravel and Craftable starter kit

This project uses Laravel 12 and a maintained Craftable fork for the administration panel.

## Requirements

- PHP 8.4.1 or later in the 8.4 series, Composer 2, and the PHP extensions reported by `composer check-platform-reqs`
- Node.js 20.19+ in the 20.x series or 22.12+, and npm
- SQLite with `pdo_sqlite`, or MariaDB/MySQL with `pdo_mysql`
- Apache 2.4 and PHP-FPM 8.4 for the local virtual host below

## Local setup

```sh
git clone https://github.com/hauzenberge/craftable_laravel_started_kit.git
cd craftable_laravel_started_kit
install -m 0600 .env.example .env
composer install
php artisan key:generate
```

Set `APP_URL=http://cyberLenin` and `APP_DEBUG=false` in `.env`. To use a local SQLite database, set `DB_CONNECTION=sqlite` and `DB_DATABASE=database/cyberlenin.sqlite`, then create the file with `touch database/cyberlenin.sqlite`. For MariaDB or MySQL, create an empty database and a dedicated database user, and set the `DB_*` values in `.env` to match.

Set `ADMIN_SEED_EMAIL` to the email for the administrator and `ADMIN_SEED_PASSWORD` to a unique password of at least 16 characters. The seeder activates the administrator and assigns the `Administrator` role. Running it again keeps an existing account's password except when replacing the old starter kit password for `admin@admin.com`. If both variables are empty, the seeder skips account creation.

```sh
php artisan migrate --seed
npm ci
npm run build
npm run craftable-prod
```

Open [the Craftable sign-in page](http://cyberLenin/admin/login) with the configured administrator credentials. Keep `.env` and the database file local.

## Apache on Debian

Place the checkout at `/var/www/cyberLenin` and complete the setup above in that directory. Confirm that `/etc/hosts` contains `127.0.1.1 cyberLenin`. The virtual host serves the `public` directory on IPv4 loopback and uses the PHP-FPM 8.4 socket at `/run/php/php8.4-fpm.sock`.

Ensure the PHP-FPM user can read the application and `.env` and write to `storage`, `bootstrap/cache`, and the SQLite database and its parent directory if you use SQLite.

```sh
sudo install -m 0644 deploy/apache/cyberLenin.conf /etc/apache2/sites-available/cyberLenin.conf
sudo a2enmod proxy_fcgi
sudo a2ensite cyberLenin
sudo apache2ctl configtest
sudo systemctl reload apache2
```

## Checks and updates

```sh
php artisan test
composer audit
npm audit
```

When updating dependencies, rebuild the public site and admin frontend and commit both lockfiles. Build assets are generated locally.
