# Government Schemes

This project now includes a PHP + MySQL rewrite that runs directly inside XAMPP with no Tomcat required.

## App Folder

Use this folder for the XAMPP version:

`C:\Users\onham\Desktop\Government Schemes\Government Schemes\php-app`

## Run With XAMPP

1. Copy `php-app` into your Apache document root as `government-schemes`
   On this PC, the active Apache root is `C:\xam\htdocs\government-schemes`
   In a standard XAMPP install, that is often `C:\xampp\htdocs\government-schemes`
2. Start `Apache` and `MySQL` from XAMPP Control Panel
3. Open `http://localhost/phpmyadmin`
4. Import `database/gov_schemes.sql`
5. Open `http://localhost/government-schemes/`

## Database Settings

The PHP app supports these optional environment variables:

- `DB_HOST`
- `DB_PORT`
- `DB_NAME`
- `DB_USER`
- `DB_PASSWORD`

Default values:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `gov_schemes`
- User: `root`
- Password: blank

## Demo Login

- Admin: `admin@gmail.com` / `admin123`
- User: `test@gmail.com` / `123`

## Legacy Source

The older JSP source is still present in `src/main/webapp` for reference, but the XAMPP-ready app is the PHP version in `php-app`.
