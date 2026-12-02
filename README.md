# Kola — PHP Car Rental

A Material Design (glass UI) car rental demo built with PHP, MySQL, and jQuery. Users can register, sign in, and browse the fleet; admins manage inventory from a separate panel.

This tree is based on [markoscekic98/phpCarRental](https://github.com/markoscekic98/phpCarRental), with security and configuration improvements on branch `cursor/php-car-rental-improvements-e936`.

## Quick start (Windows + Docker)

See **[SETUP-WINDOWS.md](SETUP-WINDOWS.md)** for a single-page guide (Docker Desktop, demo logins, troubleshooting).

```bash
docker compose up -d --build
# App: http://localhost:8080/index.html
```

The database is created from **`database/schema.sql`** on first container start.

## Requirements (manual install)

- PHP 8.0+ (8.1+ recommended)
- MySQL 8 or MariaDB with the `kola` database
- Apache or nginx with PHP, or the built-in server for local dev

## Setup (manual)

1. Import **`database/schema.sql`** in MySQL (or use `kolaDiagram.mwb` in MySQL Workbench).
2. Copy `config.example.php` to `config.local.php` and set database credentials:

```php
return [
    'db_host' => 'localhost',
    'db_name' => 'kola',
    'db_user' => 'root',
    'db_pass' => '',
];
```

Alternatively, set environment variables: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

3. Serve the project root, for example:

```bash
php -S localhost:8080 -t .
```

4. Open `http://localhost:8080/index.html`.

## Image optimization

Vehicle photos are large by default (~130 MB under `img/`). To resize originals and generate **WebP** siblings (used by the vehicles page with lazy loading):

```bash
pip install -r scripts/requirements.txt
python scripts/optimize-images.py
```

Commit the updated `.jpg`/`.png` and new `.webp` files. The products UI loads WebP when supported and falls back to the path stored in the database.

## Improvements in this fork

- **Passwords**: `password_hash()` / `password_verify()` for new users; legacy SHA-1 logins still work and are upgraded on sign-in.
- **Admin protection**: `admin.php` and all `adminModules/*` JSON endpoints require an authenticated admin user.
- **CSRF**: Tokens generated with `random_bytes()`; comparison uses `hash_equals()`.
- **Database**: UTF-8 connection, real prepared statements, optional local config file.
- **Hygiene**: Removed hardcoded credential comments, fixed PDO `bindParam` bugs, sanitized admin HTML output, corrected site meta descriptions and header links.
- **Account page**: Glass Material layout with session details and navigation.

## Fork on GitHub

To publish under your account:

1. Fork [markoscekic98/phpCarRental](https://github.com/markoscekic98/phpCarRental) on GitHub.
2. Add your fork as `origin` and push this branch:

```bash
git remote set-url origin https://github.com/YOUR_USER/phpCarRental.git
git push -u origin cursor/php-car-rental-improvements-e936
```

## License

Original project by markoscekic98; no license file was present in the upstream repository.