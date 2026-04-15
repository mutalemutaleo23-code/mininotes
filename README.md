# MiniNotes

A very simple beginner-friendly PHP + MySQL note app.

**Folder structure**

- `MiniNotes/`
  - `index.php` — main page (form + list)
  - `db.php` — database connection; put your credentials here
  - `mininotes.sql` — SQL to create database & `notes` table
  - `assets/`
    - `css/styles.css` — styles
    - `js/script.js` — simple client validation

**Database setup**

1. Import `mininotes.sql` into your MySQL server (phpMyAdmin or hosting control panel).

- Using phpMyAdmin: open phpMyAdmin, create a new database or run the SQL in the SQL tab, or use the Import tab to upload `mininotes.sql`.

**Where to put credentials**

- Edit `db.php` and set the variables at the top:

  - `$DB_HOST` — database host (often `localhost` for XAMPP, or a host provided by your hosting)
  - `$DB_NAME` — database name (default in this project: `mininotes`)
  - `$DB_USER` — DB username
  - `$DB_PASS` — DB password

**Run locally with XAMPP**

1. Put the `MiniNotes` folder inside XAMPP's `htdocs` (e.g., `C:/xampp/htdocs/MiniNotes`).
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Import `mininotes.sql` using `http://localhost/phpmyadmin` or run the SQL from the command line.
4. Open `http://localhost/MiniNotes` in your browser.

**Deploying to free hosts (e.g., InfinityFree)**

1. Create an account on the host and create a MySQL database in their control panel.
2. Note the host, database name, username, and password they give you.
3. Upload the `MiniNotes` files (all files and `assets/`) to the host's `htdocs` or `public_html` via FTP or their file manager.
4. Import `mininotes.sql` using their phpMyAdmin.
5. Edit `db.php` to replace the placeholder credentials with the ones from your host.

**Notes & Tips**

- No frameworks are used — plain PHP and PDO.
- Client validation is minimal; server-side checks are in `index.php`.
- For production, avoid showing detailed DB errors and add sanitization and CSRF protections — but those are out of scope for this beginner tutorial.

If you want, I can:
- Walk you through importing the SQL using phpMyAdmin.
- Update `db.php` with credentials if you paste them here (avoid sharing real passwords publicly).
- Deploy to a free host step-by-step.
