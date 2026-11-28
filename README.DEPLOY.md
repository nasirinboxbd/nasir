# Deploy Nasirium on cPanel

This project is a PHP and MySQL website for `https://biodata.nasirium.com`. The steps below use cPanel's File Manager and database tools; SSH or cPanel Terminal is optional.

## Requirements

- PHP 8.1 or newer, with `PDO MySQL` and `Fileinfo` enabled.
- MySQL 5.7+ or MariaDB 10.3+.
- Apache with `mod_rewrite` and `.htaccess` overrides enabled. These are standard on most cPanel hosting plans.
- HTTPS enabled for `biodata.nasirium.com` (AutoSSL/Let's Encrypt in cPanel is suitable).

## 1. Create the database in cPanel

1. Open **MySQL Database Wizard** in cPanel.
2. Create a database, for example `nasir_biodata` (cPanel will usually add your account prefix, such as `account_nasir_biodata`).
3. Create a dedicated database user and a strong password.
4. Add that user to the database and grant **All Privileges**.
5. Save the full database name, database username, password, and database host. The host is commonly `localhost`; use the value shown by your hosting provider if different.

The installer can use a database created in advance by cPanel. It will also attempt to create the database itself when the database user has permission to do so.

## 2. Upload the website files

1. In cPanel **Domains**, add `biodata.nasirium.com` as a subdomain and note its document root (often `public_html/biodata.nasirium.com` or `public_html/biodata`). Then open **File Manager** and go to that exact folder. Enable **Show Hidden Files (dotfiles)** in File Manager settings so you can confirm `.htaccess` is present.
2. Upload the project ZIP and extract it into that document root. Make sure `index.php`, `.htaccess`, `api.php`, `install.php`, `schema.sql`, and the `admin`, `assets`, `errors`, and `includes` folders are directly inside the document root, rather than inside an extra `nasir/` folder.
3. Keep the project files directly in the subdomain's document root, not in an additional nested folder. The supplied routes and error page rules assume that layout.

## 3. Configure the database and initial administrator

1. In File Manager, copy `config.example.php` to `config.local.php` in the document root.
2. Edit `config.local.php` and enter the cPanel database details. Include the account prefix in the database and username:

   ```php
   'db' => [
       'host' => 'localhost',
       'name' => 'account_nasir_biodata',
       'user' => 'account_nasir_admin',
       'password' => 'YOUR_CPANEL_DATABASE_PASSWORD',
   ],
   'admin_email' => 'you@example.com',
   'admin_password' => 'USE_A_LONG_UNIQUE_TEMPORARY_PASSWORD',
   ```

   Keep the rest of the file's existing PHP structure and replace only the example values. The password is used once to create the administrator's password hash. The `.htaccess` file blocks web requests to `config.local.php`.

3. Save the file. Do not put database credentials or the initial password in a public document or share them in a support request.

## 4. Set PHP options

In **MultiPHP Manager**, select PHP 8.1 or newer for the domain. In **Select PHP Version** or **MultiPHP INI Editor**, enable `pdo_mysql` and `fileinfo` if the hosting account exposes extension controls.

Set these PHP limits for image uploads:

```ini
upload_max_filesize = 12M
post_max_size = 16M
```

If you plan to upload larger backup JSON files through the admin panel, increase `post_max_size` and `upload_max_filesize` as needed. Some hosts also enforce a separate request-size limit.

## 5. Run the installer once

Visit `https://biodata.nasirium.com/install.php` in your browser. The installer creates the tables, administrator account, default site settings, and initial gallery records. It redirects to the admin sign-in page when complete.

If your cPanel plan provides Terminal/SSH, you can instead run `php install.php` from the document root. The database user needs permission to create and modify tables inside the selected database. If installation reports a database connection error, recheck the prefixed database name and username, database host, password, and that the user was added to the database with privileges.

After the installer succeeds:

1. **Delete `install.php`** from the document root using File Manager. Do not leave the installer publicly accessible.
2. Remove the temporary `admin_password` line from `config.local.php` and save it. The stored password hash remains in the database; sign in with the password you used during setup.
3. Sign in at `https://biodata.nasirium.com/admin/` and change the initial password if you used a temporary one.
4. Open the admin **Settings** tab and verify the canonical URL is `https://biodata.nasirium.com/`. Review contact visibility, social preview, interaction settings, and content.

## 6. Verify the domain and error pages

- Visit `https://biodata.nasirium.com/` and `https://biodata.nasirium.com/admin/`.
- Visit a nonexistent page such as `https://biodata.nasirium.com/this-page-does-not-exist`. Apache should show the custom animated 404 page with a link home.
- The supplied `.htaccess` redirects HTTP and `www.biodata.nasirium.com` requests to `https://biodata.nasirium.com` and configures custom error pages. If Apache reports that an ErrorDocument cannot be found, confirm the project files are in the subdomain's document root and that `.htaccess` is present and enabled by the host.
- `robots.txt` and `sitemap.xml` point search engines to `https://biodata.nasirium.com/`.

If the host reports an internal server error after upload, temporarily rename `.htaccess` to diagnose whether the host disallows one of its directives, then ask hosting support to enable `mod_rewrite` and the required `.htaccess` overrides. Restore `.htaccess` after resolving it; the site's routes, HTTPS redirect, and custom error pages depend on Apache rules.

## Upload storage and backups

The admin uploads images to `assets/uploads`. PHP must be able to create files in that directory. If uploads fail, check that the directory exists and that its owner/permissions match the hosting account; avoid setting it to world-writable. Image uploads accept JPG, PNG, WebP, and GIF files up to 12 MB each.

Use the admin **Backup & restore** section to download a backup. It contains website settings, page content, gallery data, and local images, so keep it private and store a separate copy away from the web root. The media library's soft-deleted files remain on disk until they are removed outside the admin panel.

Visitor records include IP addresses, visit times, device type, browser, and operating system. Include this collection in your site's privacy notice if required by your jurisdiction.

## What is managed in the admin panel

- Page content, visibility, and section ordering.
- Ten visual themes, separate English and Bangla font settings, and gallery appearance.
- Contact and Facebook visibility, the social sharing card, gallery, and media library.
- Mouse click sound presets, cursor emoji, and the print-block setting. Browsers and operating systems control screenshots, so websites cannot reliably block screenshots made with system shortcuts, extensions, or other software.
- Visitor records and total visit count.

Keep PHP, MySQL, and cPanel account credentials private. The admin password is stored as a password hash in the database. `config.local.php` and `schema.sql` are blocked from direct HTTP access by the included Apache rules.
