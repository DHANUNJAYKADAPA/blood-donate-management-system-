# Blood Donation Management System

A small PHP/MySQL application for donor registration and searching available donors.

## Run locally

1. Install PHP with the `mysqli` extension and MySQL or MariaDB (XAMPP includes these).
2. Start the web server and database service.
3. Import `blood.sql` into MySQL. For example, from a terminal:

   ```sh
   mysql -u root -p < blood.sql
   ```

   On a default XAMPP install, the MySQL root password is often blank, so omit `-p` if prompted accordingly.
4. Configure the database connection. By default, `db.php` connects to `localhost`, database `blood_donation_system`, user `root`, and an empty password. For other environments set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` in the PHP process environment.
5. Put the project directory under your web server's document root (for example, `htdocs` in XAMPP), then open `http://localhost/<project-folder>/bloodhome.html`. Do not open the HTML files directly from disk; PHP form handlers need a web server.
6. Register a donor using a unique positive numeric donor ID, then search for the donor's blood group to confirm the record was stored and can be retrieved.

## Checks

Run `php -l register.php`, `php -l acceptor.php`, and `php -l db.php` to check PHP syntax. Ensure the MySQL database is running and that the configured user can create/use the database and table.

If you already have an older `donors` table with different columns, back it up and migrate it to the schema in `blood.sql` before running this version; `CREATE TABLE IF NOT EXISTS` does not alter an existing table.
