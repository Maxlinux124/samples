# MAX DIGITAL SOLUTION

Your Vision. Our Digital Expertise.

PHP and MySQL foundation for the MAX DIGITAL SOLUTION website.

## Requirements

- PHP 8.2 or newer with PDO and the PDO MySQL driver enabled
- MySQL 8.0 or a compatible MariaDB release
- Apache with `mod_rewrite` enabled for clean URLs in production

## InfinityFree deployment

This project remains a PHP website. `index.php` at the project root forwards
requests to the existing public front controller; `index.html` is a simple
fallback page that forwards visitors to that PHP entry point. PHP hosting is
still required.

1. In InfinityFree, create the domain's MySQL database and note the exact
   database host, name, username, and password shown in the control panel.
2. Import all three SQL files from `database/migrations/` in order using
   phpMyAdmin.
3. Upload the project contents into the domain's `htdocs` directory, keeping
   the root `index.php`, `index.html`, `.htaccess`, and the `public`, `app`,
   `config`, `database`, `resources`, `routes`, and `storage` directories
   together. Do not upload the project inside an extra nested folder.
4. Create a `.env` file beside the root `index.php` using the production
   database values. Set `APP_ENV=production` and `APP_DEBUG=false`. The root
   `.htaccess` denies web access to dotfiles and application-only directories.
5. Open the domain over HTTPS and check the home page and clean URLs. If clean
   URLs fail, confirm that the host allows `.htaccess` rewrite rules.

Never put database credentials into `index.html` or public assets. The site's
inquiry and admin features require the MySQL schema to be imported and database
credentials to be configured before use. Do not create a default admin
password for production.

## Local development

1. Create a MySQL database named `max_digital_solution`.
2. Create a local `.env` file using the settings listed in `.env.example`. The application loads `.env` during bootstrap; do not commit it.
3. Apply `database/migrations/001_initial_schema.sql` to the new database using your MySQL client or database administration tool.
   Then apply `database/migrations/002_inquiries.sql` for the inquiry and chatbot tables.
   Apply `database/migrations/003_admin_foundation.sql` for login rate limits and administrator fields.

No default administrator account is created. Create the first account directly in MySQL only after
generating a PHP password hash. For example:

```text
php -r "echo password_hash('Use-a-long-random-password', PASSWORD_DEFAULT), PHP_EOL;"
```
4. From the project directory, start PHP's local server:

   ```text
   php -S 127.0.0.1:8000 -t public
   ```

5. Open `http://127.0.0.1:8000/`.

The database connection is created on demand by `config/database.php`; loading the homepage does not require MySQL to be running.

## Project layout

- `app/` contains application bootstrap and shared server-side code.
- `config/` contains application and database configuration.
- `database/migrations/` contains versioned SQL schema changes.
- `public/` contains the front controller and public assets. The root entry files support shared-host uploads where the domain document root cannot be changed.
- `resources/views/` contains shared layouts, components, and page templates.
- `routes/` maps HTTP methods and paths to handlers.
- `storage/` is reserved for private logs and uploads; do not expose it through the web server.
- `tests/` is reserved for focused automated tests as application behavior is added.
- `docs/design-system.md` records the visual direction and shared-layout conventions.

For servers where the document root is configurable, use `public/`. On shared hosting, the root `.htaccess` blocks direct web access to application-only directories. Do not commit credentials, real inquiries, private uploads, or production logs.
