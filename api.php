<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

function request_json(): array
{
    $data = json_decode((string)file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function safe_local_asset(string $path): ?string
{
    if (!preg_match('#^assets/[A-Za-z0-9_./-]+$#', $path) || str_contains($path, '..')) return null;
    $root = realpath(__DIR__ . '/assets');
    $full = realpath(__DIR__ . '/' . $path);
    if (!$root || !$full || !str_starts_with($full, $root . DIRECTORY_SEPARATOR) || !is_file($full)) return null;
    return $full;
}

function local_asset_url(mixed $value, string $fallback): string
{
    if (!is_string($value) || !preg_match('#^assets/[A-Za-z0-9_./-]+$#', $value) || str_contains($value, '..')) return $fallback;
    return $value;
}

function validate_site_config(array $input): array
{
    $saved = load_site_config();
    $fields = content_fields();
    $meta = $input['meta'] ?? [];
    foreach (['title'=>180,'description'=>400,'url'=>500,'image'=>500] as $key=>$limit) {
        if (isset($meta[$key])) $saved['meta'][$key] = clean_text($meta[$key], $limit);
    }
    if (!empty($saved['meta']['url']) && !filter_var($saved['meta']['url'], FILTER_VALIDATE_URL)) $saved['meta']['url'] = '';
    if (isset($meta['image']) && preg_match('#^https://#i', (string)$meta['image'])) {
        $saved['meta']['image'] = clean_text($meta['image'], 500);
    } elseif (isset($meta['image'])) $saved['meta']['image'] = local_asset_url($meta['image'], $saved['meta']['image']);
    $brand = $input['brand'] ?? [];
    foreach (['logo','favicon'] as $key) if (isset($brand[$key])) $saved['brand'][$key] = local_asset_url($brand[$key], $saved['brand'][$key]);
    $design = $input['design'] ?? [];
    $themes = ['midnight','pearl','emerald','rose','ocean','sakura','arctic','terracotta','royal','noir'];
    $fonts = ['SolaimanLipi','Raleway','Playfair Display','Cinzel'];
    if (isset($design['theme']) && in_array($design['theme'], $themes, true)) $saved['design']['theme'] = $design['theme'];
    if (isset($design['font']) && in_array($design['font'], $fonts, true)) $saved['design']['font'] = $design['font'];
    foreach (['primary','secondary','accent'] as $key) {
        $value = $design['colors'][$key] ?? null;
        if (is_string($value) && preg_match('/^#[0-9a-f]{6}$/i', $value)) $saved['design']['colors'][$key] = strtolower($value);
    }
    $carousel = $design['carousel'] ?? [];
    if (isset($carousel['style']) && in_array($carousel['style'], ['elegant','polaroid','cinematic'], true)) $saved['design']['carousel']['style'] = $carousel['style'];
    if (isset($carousel['overlay']) && in_array($carousel['overlay'], ['gradient','soft','dark','none'], true)) $saved['design']['carousel']['overlay'] = $carousel['overlay'];
    if (isset($carousel['interval'])) $saved['design']['carousel']['interval'] = max(2000, min(20000, (int)$carousel['interval']));
    foreach ($fields as $key => $field) if (isset($input['content'][$key])) $saved['content'][$key] = clean_text($input['content'][$key], 6000);
    $known = array_keys($saved['sections']['visible']);
    $requested = $input['sections']['order'] ?? [];
    if (is_array($requested)) {
        $order = array_values(array_unique(array_filter($requested, static fn($key) => is_string($key) && in_array($key, $known, true))));
        foreach ($known as $key) if (!in_array($key, $order, true)) $order[] = $key;
        $saved['sections']['order'] = $order;
    }
    if (isset($input['sections']['visible']) && is_array($input['sections']['visible'])) {
        foreach ($known as $key) if (array_key_exists($key, $input['sections']['visible'])) $saved['sections']['visible'][$key] = (bool)$input['sections']['visible'][$key];
    }
    foreach (['show_phone','show_email'] as $key) if (array_key_exists($key, $input['contact'] ?? [])) $saved['contact'][$key] = (bool)$input['contact'][$key];
    return $saved;
}

function save_site_config(array $site): void
{
    $stmt = db()->prepare('INSERT INTO site_config (id, config_json) VALUES (1, ?) ON DUPLICATE KEY UPDATE config_json = VALUES(config_json)');
    $stmt->execute([json_encode($site, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
}

function upload_image(array $file): array
{
    $cfg = app_config();
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('Upload did not complete.');
    if (($file['size'] ?? 0) < 1 || $file['size'] > $cfg['max_upload_bytes']) throw new RuntimeException('Each image must be smaller than 12 MB.');
    $info = @getimagesize($file['tmp_name']);
    if (!$info) throw new RuntimeException('That file is not a valid image.');
    $mime = $info['mime'] ?? '';
    $extensions = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
    if (!isset($extensions[$mime])) throw new RuntimeException('Use a JPG, PNG, WebP, or GIF image.');
    if (!is_dir($cfg['upload_dir']) && !mkdir($cfg['upload_dir'], 0755, true)) throw new RuntimeException('Could not create the image upload folder.');
    $name = bin2hex(random_bytes(18)) . '.' . $extensions[$mime];
    $destination = $cfg['upload_dir'] . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $destination)) throw new RuntimeException('Could not store the uploaded image.');
    return ['path'=>$cfg['upload_url'] . '/' . $name, 'mime'=>$mime];
}

$action = (string)($_GET['action'] ?? '');
try {
    if ($action === 'public-config' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $site = load_site_config();
        $site['gallery'] = load_gallery(true);
        json_response(['ok'=>true, 'site'=>$site]);
    }
    if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $attempts = (int)($_SESSION['login_attempts'] ?? 0);
        $last = (int)($_SESSION['login_attempt_time'] ?? 0);
        if ($attempts >= 8 && time() - $last < 900) json_response(['ok'=>false,'error'=>'Too many attempts. Try again in 15 minutes.'], 429);
        $body = request_json();
        $email = strtolower(trim((string)($body['email'] ?? '')));
        $password = (string)($body['password'] ?? '');
        $stmt = db()->prepare('SELECT id, email, password_hash FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            $_SESSION['login_attempts'] = $attempts + 1;
            $_SESSION['login_attempt_time'] = time();
            usleep(250000);
            json_response(['ok'=>false,'error'=>'Email or password is incorrect.'], 401);
        }
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['login_attempts'] = 0;
        db()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([$admin['id']]);
        json_response(['ok'=>true,'csrf'=>csrf_token(),'email'=>$admin['email']]);
    }
    if ($action === 'session' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        if (empty($_SESSION['admin_id'])) json_response(['ok'=>true,'authenticated'=>false]);
        json_response(['ok'=>true,'authenticated'=>true,'email'=>$_SESSION['admin_email'],'csrf'=>csrf_token()]);
    }
    if ($action === 'admin-data' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        require_admin();
        json_response(['ok'=>true,'site'=>load_site_config(),'gallery'=>load_gallery(),'csrf'=>csrf_token(),'content_fields'=>content_fields()]);
    }
    if ($action === 'logout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin(); require_csrf();
        $_SESSION = [];
        session_regenerate_id(true);
        json_response(['ok'=>true]);
    }
    if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin(); require_csrf();
        $site = validate_site_config(request_json());
        save_site_config($site);
        json_response(['ok'=>true,'site'=>$site]);
    }
    if ($action === 'upload-gallery' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin(); require_csrf();
        if (!isset($_FILES['image'])) json_response(['ok'=>false,'error'=>'Choose an image first.'], 400);
        $uploaded = upload_image($_FILES['image']);
        $caption = clean_text($_POST['caption'] ?? '', 500);
        $alt = clean_text($_POST['alt_text'] ?? '', 500);
        $order = (int)db()->query('SELECT COALESCE(MAX(sort_order), -1) + 1 FROM gallery')->fetchColumn();
        $stmt = db()->prepare('INSERT INTO gallery (image_path, caption, alt_text, sort_order, is_visible) VALUES (?, ?, ?, ?, 1)');
        $stmt->execute([$uploaded['path'], $caption, $alt, $order]);
        json_response(['ok'=>true,'item'=>['id'=>(int)db()->lastInsertId(),'image_path'=>$uploaded['path'],'caption'=>$caption,'alt_text'=>$alt,'sort_order'=>$order,'is_visible'=>1]]);
    }
    if ($action === 'upload-brand' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin(); require_csrf();
        if (!isset($_FILES['image'])) json_response(['ok'=>false,'error'=>'Choose an image first.'], 400);
        $uploaded = upload_image($_FILES['image']);
        $kind = ($_POST['kind'] ?? '') === 'favicon' ? 'favicon' : 'logo';
        $site = load_site_config(); $site['brand'][$kind] = $uploaded['path']; save_site_config($site);
        json_response(['ok'=>true,'path'=>$uploaded['path'],'kind'=>$kind]);
    }
    if ($action === 'gallery-update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin(); require_csrf();
        $body = request_json();
        $items = $body['items'] ?? [];
        if (!is_array($items)) json_response(['ok'=>false,'error'=>'Invalid gallery data.'], 400);
        $stmt = db()->prepare('UPDATE gallery SET caption = ?, alt_text = ?, is_visible = ? WHERE id = ?');
        foreach ($items as $item) {
            $stmt->execute([clean_text($item['caption'] ?? '', 500), clean_text($item['alt_text'] ?? '', 500), !empty($item['is_visible']) ? 1 : 0, (int)($item['id'] ?? 0)]);
        }
        json_response(['ok'=>true]);
    }
    if ($action === 'gallery-reorder' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin(); require_csrf();
        $ids = request_json()['ids'] ?? [];
        if (!is_array($ids) || count($ids) > 500) json_response(['ok'=>false,'error'=>'Invalid gallery order.'], 400);
        $stmt = db()->prepare('UPDATE gallery SET sort_order = ? WHERE id = ?');
        foreach (array_values($ids) as $i => $id) $stmt->execute([$i, (int)$id]);
        json_response(['ok'=>true]);
    }
    if ($action === 'gallery-delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin(); require_csrf();
        $id = (int)(request_json()['id'] ?? 0);
        $stmt = db()->prepare('SELECT image_path FROM gallery WHERE id = ?'); $stmt->execute([$id]); $path = $stmt->fetchColumn();
        if ($path) {
            db()->prepare('DELETE FROM gallery WHERE id = ?')->execute([$id]);
            if (str_starts_with((string)$path, 'assets/uploads/')) { $file = safe_local_asset((string)$path); if ($file) @unlink($file); }
        }
        json_response(['ok'=>true]);
    }
    if ($action === 'backup' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        require_admin();
        $site = load_site_config(); $gallery = load_gallery(); $paths = [$site['brand']['logo'],$site['brand']['favicon'],$site['meta']['image']];
        foreach ($gallery as $item) $paths[] = $item['image_path'];
        $images = [];
        foreach (array_unique($paths) as $path) {
            if (!is_string($path) || !str_starts_with($path, 'assets/')) continue;
            $full = safe_local_asset($path); if (!$full) continue;
            $images[$path] = ['mime'=>mime_content_type($full) ?: 'application/octet-stream','data'=>base64_encode((string)file_get_contents($full))];
        }
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="nasir-website-backup-' . date('Y-m-d') . '.json"');
        echo json_encode(['format'=>'nasir-site-backup-v1','created_at'=>date(DATE_ATOM),'site'=>$site,'gallery'=>$gallery,'images'=>$images], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    if ($action === 'restore' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        require_admin(); require_csrf();
        $backup = request_json();
        if (($backup['format'] ?? '') !== 'nasir-site-backup-v1' || !is_array($backup['site'] ?? null) || !is_array($backup['gallery'] ?? null) || !is_array($backup['images'] ?? null)) json_response(['ok'=>false,'error'=>'This backup file is not valid.'], 400);
        $dir = app_config()['upload_dir']; if (!is_dir($dir)) mkdir($dir, 0755, true);
        $mapping = []; $total = 0;
        foreach ($backup['images'] as $old => $image) {
            if (!is_string($old) || !is_array($image) || !isset($image['data'])) continue;
            $raw = base64_decode((string)$image['data'], true); if ($raw === false) continue;
            $total += strlen($raw); if ($total > 100 * 1024 * 1024) json_response(['ok'=>false,'error'=>'Backup images exceed the 100 MB restore limit.'], 413);
            $imageInfo = @getimagesizefromstring($raw); if (!$imageInfo) continue;
            $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'][$imageInfo['mime'] ?? ''] ?? null;
            if (!$ext) continue;
            $name = 'restore-' . bin2hex(random_bytes(14)) . '.' . $ext;
            file_put_contents($dir . '/' . $name, $raw);
            $mapping[$old] = app_config()['upload_url'] . '/' . $name;
        }
        $site = validate_site_config($backup['site']);
        foreach (['logo','favicon'] as $key) if (isset($mapping[$backup['site']['brand'][$key] ?? ''])) $site['brand'][$key] = $mapping[$backup['site']['brand'][$key]];
        if (isset($mapping[$backup['site']['meta']['image'] ?? ''])) $site['meta']['image'] = $mapping[$backup['site']['meta']['image']];
        $pdo = db(); $pdo->beginTransaction();
        try {
            save_site_config($site);
            $pdo->exec('DELETE FROM gallery');
            $insert = $pdo->prepare('INSERT INTO gallery (image_path, caption, alt_text, sort_order, is_visible) VALUES (?, ?, ?, ?, ?)');
            foreach (array_values($backup['gallery']) as $i=>$item) {
                if (!is_array($item)) continue;
                $oldPath = (string)($item['image_path'] ?? '');
                $newPath = $mapping[$oldPath] ?? local_asset_url($oldPath, '');
                if ($newPath === '') continue;
                $insert->execute([$newPath, clean_text($item['caption'] ?? '', 500), clean_text($item['alt_text'] ?? '', 500), $i, !empty($item['is_visible']) ? 1 : 0]);
            }
            $pdo->commit();
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
        json_response(['ok'=>true,'message'=>'Backup restored.']);
    }
    json_response(['ok'=>false,'error'=>'Unknown request.'], 404);
} catch (Throwable $e) {
    json_response(['ok'=>false,'error'=>'The request could not be completed. Check the server configuration and database connection.'], 500);
}

