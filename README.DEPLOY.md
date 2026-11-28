# PHP and MySQL deployment

The dynamic version uses PHP 8.1 or newer with PDO MySQL, Fileinfo, and MySQL 5.7+/MariaDB 10.3+. It will not run as a GitHub Pages site; deploy it to a PHP-enabled host with a MySQL database.

## Configure the server

1. Copy `config.example.php` to `config.local.php` and enter the MySQL host, database name, user, and password. The database user needs permission to create the database and tables. `config.local.php` is excluded from Git and blocked from direct reads by the included Apache rules.
2. Set `NASIR_ADMIN_PASSWORD` in the PHP environment to the chosen admin password. The admin email defaults to `nasir.buet.ce@gmail.com`; it can be changed with `NASIR_ADMIN_EMAIL`. PHP hashes the password before storing it in MySQL.
3. Upload the site files to the web root and allow PHP to write to `assets/uploads`.
4. From the project directory, run the one-command installer: `php install.php`. It creates the database if needed, creates all tables, seeds default settings and page content, and imports the WhatsApp images in `assets`. The command refuses to run again once an administrator exists.
5. Sign in at `/admin/`. After setup, remove `install.php` from the deployed web root.

For Apache, the supplied `.htaccess` selects `index.php`, disables directory listings, and blocks access to configuration and schema files. For Nginx or another server, configure `index.php` as the directory index and deny direct requests to `config.local.php`, `schema.sql`, and `install.php` after setup. Restrict the uploads directory to static image delivery only.

Set PHP `upload_max_filesize` to at least `12M` and `post_max_size` to at least `16M` for image uploads. Increase both if you plan to restore larger backup files.

## Admin features

- Edit page metadata and the main English and Bengali headings and copy.
- Upload a profile logo or favicon and gallery images. Image upload accepts JPG, PNG, WebP, and GIF up to 12 MB each, with local previews and per-file progress.
- Choose five themes, page font, accent colors, carousel frame, overlay, and rotation interval.
- Show or hide contact methods and each page section, and drag sections or gallery images to reorder them.
- Download or restore a JSON backup containing the site settings, content, gallery records, and local images. Keep backups private because they include the site's photos.

The supplied admin password is intentionally not committed to the repository. Set it as `NASIR_ADMIN_PASSWORD` on the PHP host before running the installer; later sign-ins are checked against the stored password hash.
