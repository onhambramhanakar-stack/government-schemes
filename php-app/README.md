# Government Schemes PHP App

This is the XAMPP-ready PHP + MySQL version of the project. It does not need Tomcat.

## Run With XAMPP

1. Copy the `php-app` folder into your Apache document root as `government-schemes`
   On this PC, the active Apache root is `C:\xam\htdocs\government-schemes`
   In a standard XAMPP install, that is often `C:\xampp\htdocs\government-schemes`
2. Start `Apache` and `MySQL` from XAMPP
3. Import `database/gov_schemes.sql` into phpMyAdmin
4. Open `http://localhost/government-schemes/`

## Database Settings

The app reads these environment variables if you want custom MySQL settings:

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
