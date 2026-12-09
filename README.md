# Blood Donation Management System

A small PHP/MySQL application for donor registration and searching available donors.

## Important: PHP must run through a PHP-capable web server

If submitting a form opens the contents of `register.php` or `acceptor.php` in the browser, your browser is getting the PHP file as a static file instead of sending it to PHP for execution. This is a server setup issue, not a form issue. Do not use `file://`, VS Code Live Server, or GitHub Pages to run this project; they do not execute PHP.

### Quick local run (PHP built-in server)

1. Install PHP with the `mysqli` extension and MySQL or MariaDB.
2. Start the MySQL/MariaDB service.
3. Import the database schema from the project directory:

   ```sh
   mysql -u root -p < blood.sql
   ```

   For a local XAMPP install with a blank root password, use `mysql -u root < blood.sql` (or import `blood.sql` through phpMyAdmin).
4. From this project directory, start the PHP server:
   - Windows: double-click `run-local.bat`.
   - macOS/Linux: run `sh run-local.sh`.
   - Or run directly: `php -S 127.0.0.1:8000 -t .`
5. Open **http://127.0.0.1:8000/bloodhome.html** in your browser. Keep the terminal/server window open while using the app.

The PHP built-in server does not start MySQL for you; MySQL must be running separately. The default DB connection in `db.php` is host `localhost`, database `blood_donation_system`, user `root`, and an empty password. For other settings, configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` in the PHP process environment.

### Run with XAMPP

1. Copy the project folder into XAMPP's `htdocs` directory.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Import `blood.sql` using phpMyAdmin.
4. Visit `http://localhost/<project-folder>/bloodhome.html` (replace `<project-folder>` with the actual folder name).

Do not open the HTML files directly from disk. Use the `http://localhost/...` address served by Apache.

## Troubleshooting

- **PHP source appears in the browser:** You are not using a PHP-enabled server. Stop using Live Server or a `file://` URL, start the PHP built-in server or Apache as above, and open the matching `http://127.0.0.1:8000/...` or `http://localhost/...` URL. Never publish PHP source files through a static file server.
- **Cannot connect to MySQL:** Confirm MySQL is running and the values in `db.php` match your local database credentials.
- **Unknown database/table or missing column:** Import `blood.sql`. If a `donors` table from an older version already exists, back it up and migrate it to the schema in `blood.sql`; `CREATE TABLE IF NOT EXISTS` does not modify existing tables.
- **Port 8000 is in use:** Run `php -S 127.0.0.1:8001 -t .` and visit `http://127.0.0.1:8001/bloodhome.html` instead.

## Checks

Run `php -l register.php`, `php -l acceptor.php`, and `php -l db.php` to check PHP syntax. Register a donor using a unique positive numeric donor ID, then search for the donor's blood group to confirm the record was stored and can be retrieved.
