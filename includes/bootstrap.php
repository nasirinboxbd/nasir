<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['httponly' => true, 'secure' => $secure, 'samesite' => 'Lax']);
    session_start();
}

/** Generate a URL from an application route name. */
function route_url(string $name, array $parameters = []): string
{
    $routes = [
        'site.home' => '/',
        'admin.dashboard' => '/admin/',
        'api.endpoint' => '/api',
        'api.backup' => '/api/backup',
    ];
    if (!isset($routes[$name])) throw new InvalidArgumentException('Unknown route: ' . $name);
    $url = $routes[$name];
    if ($name === 'api.endpoint' && isset($parameters['action'])) {
        $url .= '/' . rawurlencode((string)$parameters['action']);
        unset($parameters['action']);
    }
    $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $base = str_ends_with($script, '/admin/index.php')
        ? rtrim(dirname(dirname($script)), '/.')
        : rtrim(dirname($script), '/.');
    return $base . $url . ($parameters ? '?' . http_build_query($parameters) : '');
}

function app_config(): array
{
    static $config;
    if ($config !== null) return $config;
    $local = is_file(__DIR__ . '/../config.local.php') ? require __DIR__ . '/../config.local.php' : [];
    $local = is_array($local) ? $local : [];
    $env = static fn(string $key, mixed $fallback = null): mixed => (($value = getenv($key)) !== false && $value !== '') ? $value : $fallback;
    $db = $local['db'] ?? [];
    $config = [
        'db' => [
            'host' => (string)$env('NASIR_DB_HOST', $db['host'] ?? '127.0.0.1'),
            'name' => (string)$env('NASIR_DB_NAME', $db['name'] ?? 'nasir_biodata'),
            'user' => (string)$env('NASIR_DB_USER', $db['user'] ?? 'root'),
            'password' => (string)$env('NASIR_DB_PASSWORD', $db['password'] ?? ''),
            'charset' => 'utf8mb4',
        ],
        'admin_email' => (string)$env('NASIR_ADMIN_EMAIL', $local['admin_email'] ?? 'nasir.buet.ce@gmail.com'),
        'admin_password' => (string)$env('NASIR_ADMIN_PASSWORD', $local['admin_password'] ?? ''),
        'max_upload_bytes' => 12 * 1024 * 1024,
        'upload_dir' => __DIR__ . '/../assets/uploads',
        'upload_url' => 'assets/uploads',
    ];
    return $config;
}

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    $c = app_config()['db'];
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $c['host'], $c['name'], $c['charset']);
    $pdo = new PDO($dsn, $c['user'], $c['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function content_fields(): array
{
    return [
        'hero.name' => ['Name', 'Md. Nasir Uddin'],
        'hero.title' => ['Main title', 'Assistant Authorized Officer'],
        'hero.subtitle' => ['Short introduction', 'RAJUK, Bangladesh · Civil Engineer · BUET Graduate'],
        'personal.title' => ['Personal details heading', 'Personal Details'],
        'personal.full_name' => ['Personal · full name', 'Md. Nasir Uddin'],
        'personal.date_of_birth' => ['Personal · date of birth', '17 October 1997'],
        'personal.age' => ['Personal · age', '28 years'],
        'personal.religion' => ['Personal · religion', 'Islam — Sunni'],
        'personal.blood_group' => ['Personal · blood group', 'B+'],
        'personal.height_weight' => ['Personal · height and weight', '5′6″ · 65 kg'],
        'personal.marital_status' => ['Personal · marital status', 'Unmarried'],
        'personal.languages' => ['Personal · languages', 'Bengali, English'],
        'personal.present_address' => ['Personal · present address', 'Mirpur-13, Dhaka'],
        'personal.permanent_address' => ['Personal · permanent address', 'Namila, Kapasia, Gazipur'],
        'occupation.title' => ['Occupation heading', 'Occupation'],
        'occupation.grade' => ['Occupation · grade and service', '9th Grade · Government Service · Since 2024'],
        'occupation.position' => ['Occupation · position', 'Assistant Authorized Officer'],
        'occupation.organization' => ['Occupation · organization', 'Capital Development Authority (RAJUK), Bangladesh'],
        'occupation.duty1' => ['Occupation · responsibility 1', 'Scrutinizing building plans'],
        'occupation.duty2' => ['Occupation · responsibility 2', 'Granting construction permits & occupancy certificates'],
        'occupation.duty3' => ['Occupation · responsibility 3', 'Resolving public complaints'],
        'education.title' => ['Education heading', 'Education'],
        'education.institution1' => ['Education · institution 1', 'Bangladesh University of Engineering & Technology (BUET)'],
        'education.degree1' => ['Education · qualification 1', 'BSc in Civil Engineering — Graduated 2022'],
        'education.institution2' => ['Education · institution 2', 'Notre Dame College, Dhaka'],
        'education.degree2' => ['Education · qualification 2', 'Higher Secondary Education (HSC)'],
        'education.institution3' => ['Education · institution 3', 'Kapalaswar High School, Kapasia, Gazipur'],
        'education.degree3' => ['Education · qualification 3', 'Secondary Education (SSC)'],
        'intro.title' => ['Self introduction heading', 'Self Introduction'],
        'intro.body' => ['Self introduction text', 'I am Md. Nasir Uddin, 28 years old, from Gazipur district, currently residing in Dhaka. I completed my graduation in Civil Engineering from BUET in 2022. Since 2024, I have been serving as an Assistant Authorized Officer at RAJUK — scrutinizing building plans, assisting in granting construction permits and occupancy certificates, and resolving public complaints. I belong to a small and supportive family whose values have shaped my character. My hobby is computer programming, which enhances my analytical thinking and problem-solving ability. I aspire to serve the nation with honesty, dedication, and integrity.'],
        'family.title' => ['Family heading', 'Family Details'],
        'family.father_name' => ['Family · father name', 'Md. Momtaz Uddin'],
        'family.father_note' => ['Family · father note', 'Late (Rahimahullah)'],
        'family.mother_name' => ['Family · mother name', 'Anowara Begum'],
        'family.mother_note' => ['Family · mother note', 'Housemaker'],
        'family.brother1_name' => ['Family · elder brother', 'Md. Aminul Islam'],
        'family.brother1_note' => ['Family · elder brother role', 'Imam & Farmer'],
        'family.brother2_name' => ['Family · brother 2', 'Md. Amdadul Haque'],
        'family.brother2_note' => ['Family · brother 2 role', 'Farmer & Grocery'],
        'family.brother3_name' => ['Family · brother 3', 'Md. Asadullah'],
        'family.brother3_note' => ['Family · brother 3 role', 'Living abroad — Malaysia'],
        'family.brother4_name' => ['Family · brother 4', 'Md. Tanzil'],
        'family.brother4_note' => ['Family · brother 4 role', 'Manages Grocery Shop'],
        'family.sister_name' => ['Family · sister', 'Momotaz Parvin'],
        'family.sister_note' => ['Family · sister role', 'Housemaker'],
        'hobbies.title' => ['Hobbies heading', 'Hobbies & Interests'],
        'hobbies.item1' => ['Hobby 1', 'Computer Programming'],
        'hobbies.item2' => ['Hobby 2', 'Reading Books'],
        'hobbies.item3' => ['Hobby 3', 'Mentoring'],
        'partner.title' => ['Preferred partner heading', 'Preferred Partner'],
        'partner.intro' => ['Preferred partner introduction', 'Seeking a pious, practicing Muslimah as a life partner. I would like to extend this beautiful relationship to Jannah.'],
        'partner.age_label' => ['Partner preference · age label', 'Age Range'],
        'partner.age_value' => ['Partner preference · age', '21 – 26 years'],
        'partner.education_label' => ['Partner preference · education label', 'Education'],
        'partner.education_value' => ['Partner preference · education', 'At least BSc'],
        'partner.location_label' => ['Partner preference · location label', 'Location'],
        'partner.location_value' => ['Partner preference · location', 'Any District'],
        'partner.religion_label' => ['Partner preference · religion label', 'Religion'],
        'partner.religion_value' => ['Partner preference · religion', 'Islam (Practicing)'],
        'partner.marital_label' => ['Partner preference · marital status label', 'Marital Status'],
        'partner.marital_value' => ['Partner preference · marital status', 'Never Married'],
        'partner.character_label' => ['Partner preference · character label', 'Character'],
        'partner.character_value' => ['Partner preference · character', 'Has Clean Past'],
        'gallery.title' => ['Gallery heading', 'A glimpse of my life'],
        'gallery.subtitle' => ['Gallery subtitle', 'Family, memories & little joys'],
        'expectations.title' => ['Bengali expectations heading', 'জীবনসঙ্গীনীর ক্ষেত্রে প্রত্যাশা'],
        'expectations.intro' => ['Bengali expectations introduction', 'নিজের সীমাবদ্ধতা ও বাস্তবতা মাথায় রেখে বিনীতভাবে জীবনসঙ্গীনীর ক্ষেত্রে আমার কিছু প্রত্যাশা তুলে ধরছি—'],
        'expectations.item1' => ['Expectation 1', 'দ্বীনদারিতা ও পরিমিতিবোধ: যিনি আল্লাহভীতি (তাকওয়া) ও হালাল-হারামের বোধকে জীবনের পাথেয় মনে করবেন এবং দুনিয়াবি চাহিদায় পরিমিতিবোধ ও বাস্তববাদিতা বজায় রাখবেন।'],
        'expectations.item2' => ['Expectation 2', 'সবর ও শোকরগুজারি: রিজিকের মালিক একমাত্র মহান আল্লাহ তা‘আলা—এই বিশ্বাসে অবিচল থেকে স্বল্পতা বা প্রাচুর্য যেকোনো অবস্থায় সবর ও আল্লাহর প্রতি কৃতজ্ঞতা প্রকাশ করবেন।'],
        'expectations.item3' => ['Expectation 3', 'পারস্পরিক বোঝাপড়া ও ধৈর্য: স্বামীর দায়িত্ব ও কর্মব্যস্ততা সহানুভূতির সাথে বুঝবেন এবং মতপার্থক্য হলে তর্কে না জড়িয়ে পারস্পরিক সম্মান বজায় রেখে শান্তভাবে সমাধানের মানসিকতা রাখবেন।'],
        'expectations.item4' => ['Expectation 4', 'সংসারী ও সুপরামর্শদাত্রী: সংসারের প্রতি আন্তরিক হবেন, সুখ-দুঃখের বিশ্বস্ত সাথী হয়ে পাশে থাকবেন এবং জীবনের গুরুত্বপূর্ণ সিদ্ধান্তে কল্যাণকামী পরামর্শ দেবেন।'],
        'expectations.item5' => ['Expectation 5', 'পারিবারিক শ্রদ্ধাবোধ ও আমানতদারি: নিজের বাবা-মা ও ভাই-বোনের পাশাপাশি শ্বশুর-শাশুড়ির প্রতিও শ্রদ্ধাশীল ও দায়িত্ববান হবেন এবং স্বামীর সম্মান, গোপনীয়তা ও সম্পদের বিশ্বস্ত আমানতদার থাকবেন।'],
        'expectations.closing' => ['Bengali closing wish', 'পরিশেষে, মহান আল্লাহর সন্তুষ্টিকে সামনে রেখে পরস্পরের পরিপূরক হয়ে একটি শান্তিময় ও বরকতময় সংসার গড়ে তোলাই আমার একান্ত কামনা।'],
        'contact.name' => ['Contact name', 'Md. Nasir Uddin'],
        'contact.role' => ['Contact role', 'Assistant Authorized Officer · RAJUK · Civil Engineer – BUET'],
        'contact.phone' => ['Phone number', '01709606135'],
        'contact.email' => ['Email address', 'nasir.buet.ce@gmail.com'],
        'footer.text' => ['Footer text', 'Biodata — Md. Nasir Uddin — 2026'],
    ];
}

function default_site_config(): array
{
    $content = [];
    foreach (content_fields() as $key => $field) $content[$key] = $field[1];
    return [
        'meta' => ['title' => 'Md. Nasir Uddin — Marriage Biodata', 'description' => 'Marriage biodata of Md. Nasir Uddin.', 'url' => 'https://biodata.nasirium.com/', 'image' => 'assets/preview.png'],
        'brand' => ['logo' => 'assets/profile.jpg', 'favicon' => 'assets/favicon.png'],
        'design' => ['theme' => 'midnight', 'english_font' => 'Raleway', 'bangla_font' => 'SolaimanLipi', 'colors' => ['primary' => '#e8547a', 'secondary' => '#f0b840', 'accent' => '#38d9c0'], 'carousel' => ['style' => 'elegant', 'interval' => 6000, 'overlay' => 'gradient']],
        'content' => $content,
        'sections' => [
            'order' => ['header','personal','occupation','education','intro','family','hobbies','partner','gallery','expectations','contact','footer'],
            'visible' => ['header'=>true,'personal'=>true,'occupation'=>true,'education'=>true,'intro'=>true,'family'=>true,'hobbies'=>true,'partner'=>true,'gallery'=>true,'expectations'=>true,'contact'=>true,'footer'=>true],
        ],
        'contact' => ['show_phone' => true, 'show_email' => true, 'facebook_url' => '', 'show_facebook' => false],
        'interaction' => ['click_sound' => true, 'sound_preset' => 'soft-chime', 'cursor_emoji' => '❤️', 'block_print' => true],
    ];
}

function load_site_config(): array
{
    try {
        $row = db()->query('SELECT config_json FROM site_config WHERE id = 1')->fetch();
        if ($row && ($saved = json_decode($row['config_json'], true)) && is_array($saved)) {
            $config = array_replace_recursive(default_site_config(), $saved);
            if (empty($config['meta']['url'])) $config['meta']['url'] = 'https://biodata.nasirium.com/';
            $legacyFont = $saved['design']['font'] ?? null;
            if (!isset($saved['design']['english_font']) && in_array($legacyFont, ['Raleway','Playfair Display','Cinzel'], true)) $config['design']['english_font'] = $legacyFont;
            if (!isset($saved['design']['bangla_font']) && $legacyFont === 'SolaimanLipi') $config['design']['bangla_font'] = 'SolaimanLipi';
            unset($config['design']['font']);
            return $config;
        }
    } catch (Throwable $e) {
        // The setup page explains how to initialize the database.
    }
    return default_site_config();
}

function load_gallery(bool $visibleOnly = false): array
{
    try {
        $sql = 'SELECT id, image_path, caption, alt_text, sort_order, is_visible FROM gallery';
        if ($visibleOnly) $sql .= ' WHERE is_visible = 1';
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        return db()->query($sql)->fetchAll();
    } catch (Throwable $e) { return []; }
}

function ensure_visitor_log_table(): void
{
    static $ready = false;
    if ($ready) return;
    db()->exec('CREATE TABLE IF NOT EXISTS visitor_logs (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        ip_address VARCHAR(45) NOT NULL,
        device_type VARCHAR(40) NOT NULL,
        browser VARCHAR(120) NOT NULL,
        operating_system VARCHAR(80) NOT NULL,
        user_agent VARCHAR(512) NOT NULL,
        visited_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX visitor_logs_time (visited_at, id),
        INDEX visitor_logs_ip (ip_address)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    $ready = true;
}

function visitor_request_details(): array
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    if (!filter_var($ip, FILTER_VALIDATE_IP)) $ip = 'Unknown';
    $ua = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 512);
    $browser = 'Unknown browser';
    $version = '';
    foreach ([
        'Microsoft Edge' => '/(?:EdgA?|EdgiOS)\/([\d.]+)/i',
        'Opera' => '/(?:OPR|Opera)\/([\d.]+)/i',
        'Samsung Internet' => '/SamsungBrowser\/([\d.]+)/i',
        'Firefox' => '/(?:Firefox|FxiOS)\/([\d.]+)/i',
        'Chrome' => '/(?:Chrome|CriOS)\/([\d.]+)/i',
        'Safari' => '/Version\/([\d.]+).*Safari/i',
    ] as $name => $pattern) {
        if (preg_match($pattern, $ua, $match)) { $browser = $name; $version = $match[1]; break; }
    }
    if (preg_match('/bot|crawler|spider|slurp|preview/i', $ua)) $device = 'Bot / crawler';
    elseif (preg_match('/iPad|Tablet|Kindle|Silk/i', $ua) || (stripos($ua, 'Android') !== false && stripos($ua, 'Mobile') === false)) $device = 'Tablet';
    elseif (preg_match('/iPhone|iPod|Windows Phone|Android.*Mobile|\bMobi\b/i', $ua)) $device = 'Phone';
    else $device = 'Laptop / desktop';
    if (preg_match('/Windows NT 10/i', $ua)) $os = 'Windows 10/11';
    elseif (preg_match('/Windows NT 6\.1/i', $ua)) $os = 'Windows 7';
    elseif (preg_match('/Windows/i', $ua)) $os = 'Windows';
    elseif (preg_match('/Android/i', $ua)) $os = 'Android';
    elseif (preg_match('/iPhone|iPad|iPod/i', $ua)) $os = 'iOS / iPadOS';
    elseif (preg_match('/Mac OS X|Macintosh/i', $ua)) $os = 'macOS';
    elseif (preg_match('/CrOS/i', $ua)) $os = 'ChromeOS';
    elseif (preg_match('/Linux/i', $ua)) $os = 'Linux';
    else $os = 'Other';
    return ['ip_address'=>$ip,'device_type'=>$device,'browser'=>$browser . ($version !== '' ? ' ' . $version : ''),'operating_system'=>$os,'user_agent'=>$ua];
}

function record_visitor(): void
{
    if (!empty($_SESSION['admin_id'])) return;
    try {
        if (isset($_COOKIE['nasir_visitor'])) {
            $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
            $cookiePath = rtrim(dirname($script), '/.');
            setcookie('nasir_visitor', '', ['expires'=>time()-3600,'path'=>($cookiePath === '' ? '' : $cookiePath) . '/','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','httponly'=>true,'samesite'=>'Lax']);
        }
        ensure_visitor_log_table();
        $details = visitor_request_details();
        $visitedAt = (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
        $stmt = db()->prepare('INSERT INTO visitor_logs (ip_address, device_type, browser, operating_system, user_agent, visited_at) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$details['ip_address'],$details['device_type'],$details['browser'],$details['operating_system'],$details['user_agent'],$visitedAt]);
    } catch (Throwable $e) {
        // Visitor analytics should never prevent the public page from loading.
    }
}

function total_visits(): int
{
    try {
        ensure_visitor_log_table();
        return (int)db()->query('SELECT COUNT(*) FROM visitor_logs')->fetchColumn();
    } catch (Throwable $e) { return 0; }
}

function ensure_media_trash_table(): void
{
    static $ready = false;
    if ($ready) return;
    db()->exec('CREATE TABLE IF NOT EXISTS media_trash (
        path VARCHAR(500) NOT NULL PRIMARY KEY,
        deleted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        deleted_by INT UNSIGNED NOT NULL,
        INDEX media_trash_date (deleted_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    $ready = true;
}

function json_response(array $body, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) json_response(['ok'=>false, 'error'=>'Please sign in.'], 401);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function require_csrf(): void
{
    $provided = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? '');
    if (!is_string($provided) || !hash_equals(csrf_token(), $provided)) json_response(['ok'=>false, 'error'=>'Your session token expired. Refresh and try again.'], 419);
}

function clean_text(mixed $value, int $max = 2000): string
{
    if (!is_string($value)) return '';
    $value = trim(strip_tags($value));
    return function_exists('mb_substr') ? mb_substr($value, 0, $max, 'UTF-8') : substr($value, 0, $max);
}

function site_base_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $scheme = $https ? 'https' : 'http';
    return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
}

