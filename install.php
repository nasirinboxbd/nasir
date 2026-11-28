<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

function create_database_if_needed(): void
{
    $c = app_config()['db'];
    if (!preg_match('/^[A-Za-z0-9_]+$/', $c['name'])) throw new RuntimeException('Database name may contain only letters, numbers, and underscores.');
    $server = new PDO('mysql:host=' . $c['host'] . ';charset=utf8mb4', $c['user'], $c['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    try {
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . $c['name'] . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    } catch (PDOException $createError) {
        // Shared cPanel databases are usually created in the hosting panel, so
        // the assigned database user may connect to the DB without CREATE DATABASE permission.
        try {
            new PDO('mysql:host=' . $c['host'] . ';dbname=' . $c['name'] . ';charset=utf8mb4', $c['user'], $c['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        } catch (Throwable $connectError) {
            throw new RuntimeException('Create the database in cPanel and grant its database user access, or allow this account to create databases.', 0, $createError);
        }
    }
}

try {
    create_database_if_needed();
    $pdo = db();
    foreach (explode(';', (string)file_get_contents(__DIR__ . '/schema.sql')) as $statement) {
        if (trim($statement) !== '') $pdo->exec($statement);
    }
    if ((int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) {
        if (PHP_SAPI === 'cli') { fwrite(STDERR, "This site is already installed.\n"); exit(1); }
        http_response_code(409); exit('This site is already installed. Remove or restrict install.php.');
    }
    $config = app_config();
    if (!filter_var($config['admin_email'], FILTER_VALIDATE_EMAIL) || strlen($config['admin_password']) < 8) {
        if (PHP_SAPI === 'cli') { fwrite(STDERR, "Set NASIR_ADMIN_PASSWORD before running this command.\n"); exit(1); }
        http_response_code(500);
        exit('Set NASIR_ADMIN_EMAIL and NASIR_ADMIN_PASSWORD on the server first. The password must be at least 8 characters.');
    }
    $pdo->beginTransaction();
    $admin = $pdo->prepare('INSERT INTO admins (email, password_hash) VALUES (?, ?)');
    $admin->execute([$config['admin_email'], password_hash($config['admin_password'], PASSWORD_DEFAULT)]);
    $site = $pdo->prepare('INSERT INTO site_config (id, config_json) VALUES (1, ?) ON DUPLICATE KEY UPDATE config_json = VALUES(config_json)');
    $site->execute([json_encode(default_site_config(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    $galleryCount = (int)$pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn();
    if ($galleryCount === 0) {
        $insert = $pdo->prepare('INSERT INTO gallery (image_path, caption, alt_text, sort_order, is_visible) VALUES (?, ?, ?, ?, 1)');
        $files = glob(__DIR__ . '/assets/whatsapp-*') ?: [];
        sort($files, SORT_NATURAL | SORT_FLAG_CASE);
        foreach ($files as $i => $file) {
            $name = basename($file);
            if (!preg_match('/^whatsapp-[a-zA-Z0-9_-]+\.(jpe?g|png|webp|gif)$/i', $name)) continue;
            $insert->execute(['assets/' . $name, 'Family moments', 'Family photo ' . ($i + 1), $i]);
        }
    }
    $pdo->commit();
    if (PHP_SAPI === 'cli') {
        fwrite(STDOUT, "Database created and seeded successfully.\nAdministrator: {$config['admin_email']}\nGallery photos imported: " . $pdo->query('SELECT COUNT(*) FROM gallery')->fetchColumn() . "\nSign in at /admin/\n");
        exit(0);
    }
    header('Location: ' . route_url('admin.dashboard'));
    exit;
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'Installation failed: ' . $e->getMessage() . "\n");
        exit(1);
    }
    http_response_code(500); echo 'Installation failed. Check the database settings and ensure the MySQL database exists.';
}
