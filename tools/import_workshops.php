<?php

/*
 * Nhập hộ sản xuất từ CSV bằng MySQLi (S3-3, C06; GT 6.3, 7.2).
 * Script PHP thuần, chạy dòng lệnh, KHÔNG nạp Laravel:
 *
 *   php tools/import_workshops.php                         (mặc định tools/data/workshops.csv)
 *   php tools/import_workshops.php tools/data/workshops-loi.csv
 *
 * Kết quả giống Admin tạo thẳng hộ (UserAccountService::createArtisan, C01):
 * user artisan active + workshop đã duyệt (approved_by = admin id nhỏ nhất) + danh mục.
 * Mọi dòng nằm trong MỘT giao tác: có 1 dòng lỗi thì rollback, không hộ nào được thêm (TC30).
 * Mật khẩu tạm chỉ in ra màn hình một lần, không ghi ra tệp.
 */

if (PHP_SAPI !== 'cli') {
    exit("Chỉ chạy bằng dòng lệnh.\n");
}

const ROOT = __DIR__ . '/..';
const STYLES = ['traditional', 'modern', 'mixed'];
// Vùng làng Bát Tràng – giống ArtisanApplicationRequest::LAT_* / LNG_* (A07, T05)
const LAT_MIN = 20.9707;
const LAT_MAX = 20.9826;
const LNG_MIN = 105.9078;
const LNG_MAX = 105.9182;
// D22: "HH:MM–HH:MM, <ngày>", gạch nối U+2013
const OPENING_DAYS = ['T2–CN', 'T2–T7', 'T2–T6', 'T7–CN'];
const COLUMNS = [
    'email', 'name', 'phone', 'workshop_name', 'slug', 'owner_name', 'style', 'short_intro',
    'family_history', 'address', 'latitude', 'longitude', 'categories', 'opening_hours',
];

// Múi giờ giống config/app.php để approved_at, created_at khớp dữ liệu Laravel ghi
date_default_timezone_set('Asia/Ho_Chi_Minh');

// ---------- Đọc .env (không có thư viện dotenv vì không nạp Laravel) ----------
function readEnv(string $path): array
{
    if (! is_file($path)) {
        throw new RuntimeException("Không tìm thấy tệp .env ở {$path}.");
    }

    $env = [];
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || ! str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $env[trim($key)] = trim(trim($value), "\"'");
    }

    return $env;
}

// Biến môi trường của tiến trình được ưu tiên hơn .env (ví dụ DB_DATABASE=vcraft_test khi thử)
function envValue(array $env, string $key, string $default = ''): string
{
    $value = getenv($key);

    return $value !== false ? $value : ($env[$key] ?? $default);
}

// ---------- Đọc CSV ----------
/** @return list<array{line: int, data: array<string, string>}> */
function readCsv(string $path): array
{
    $handle = @fopen($path, 'r');
    if ($handle === false) {
        throw new RuntimeException("Không mở được tệp CSV {$path}.");
    }

    $header = fgetcsv($handle, escape: '');
    if ($header === false) {
        throw new RuntimeException('Tệp CSV rỗng.');
    }
    $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);   // bỏ BOM UTF-8 nếu lưu từ Excel
    $header = array_map('trim', $header);

    $missing = array_diff(COLUMNS, $header);
    if ($missing) {
        throw new RuntimeException('CSV thiếu cột: ' . implode(', ', $missing) . '.');
    }

    $rows = [];
    $line = 1;
    while (($values = fgetcsv($handle, escape: '')) !== false) {
        $line++;
        if ($values === [null]) {
            continue;   // dòng trống
        }
        if (count($values) !== count($header)) {
            throw new RuntimeException("Dòng {$line}: có " . count($values) . ' cột, cần ' . count($header) . ' cột.');
        }
        $rows[] = ['line' => $line, 'data' => array_map('trim', array_combine($header, $values))];
    }
    fclose($handle);

    if (! $rows) {
        throw new RuntimeException('Tệp CSV không có dòng dữ liệu nào.');
    }

    return $rows;
}

// ---------- Kiểm tra một dòng (không cần CSDL) ----------
/** @return list<string> danh sách lỗi */
function validateRow(array $r, array $categoryIds): array
{
    $errors = [];
    $required = ['email', 'name', 'workshop_name', 'slug', 'owner_name', 'style', 'short_intro',
        'family_history', 'address', 'latitude', 'longitude', 'categories'];
    foreach ($required as $column) {
        if ($r[$column] === '') {
            $errors[] = "thiếu {$column}";
        }
    }
    if ($errors) {
        return $errors;
    }

    if (! filter_var($r['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($r['email']) > 150) {
        $errors[] = "email \"{$r['email']}\" không hợp lệ";
    }
    if (! preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $r['slug']) || strlen($r['slug']) > 150) {
        $errors[] = "slug \"{$r['slug']}\" chỉ gồm chữ thường không dấu, số và dấu gạch ngang";
    }
    foreach (['name' => 100, 'owner_name' => 100, 'workshop_name' => 150, 'phone' => 20,
        'short_intro' => 300, 'address' => 255, 'opening_hours' => 100] as $column => $max) {
        if (mb_strlen($r[$column]) > $max) {
            $errors[] = "{$column} dài quá {$max} ký tự";
        }
    }
    if (! in_array($r['style'], STYLES, true)) {
        $errors[] = "style \"{$r['style']}\" phải là traditional, modern hoặc mixed";
    }

    // Hộ đã duyệt phải có tọa độ trong vùng làng (A07, T05)
    $lat = filter_var($r['latitude'], FILTER_VALIDATE_FLOAT);
    $lng = filter_var($r['longitude'], FILTER_VALIDATE_FLOAT);
    if ($lat === false || $lng === false || $lat < LAT_MIN || $lat > LAT_MAX || $lng < LNG_MIN || $lng > LNG_MAX) {
        $errors[] = 'tọa độ phải nằm trong vùng làng Bát Tràng (vĩ độ ' . LAT_MIN . '–' . LAT_MAX
            . ', kinh độ ' . LNG_MIN . '–' . LNG_MAX . ')';
    }

    foreach (explode('|', $r['categories']) as $slug) {
        if (! isset($categoryIds[trim($slug)])) {
            $errors[] = "danh mục \"{$slug}\" không tồn tại";
        }
    }

    if ($r['opening_hours'] !== '' && ! validOpeningHours($r['opening_hours'])) {
        $errors[] = "opening_hours \"{$r['opening_hours']}\" sai định dạng D22 (ví dụ 08:00–17:00, T2–CN)";
    }

    return $errors;
}

// D22: giờ HH:MM trong 06:00–22:00, giờ mở < giờ đóng, ngày thuộc 4 giá trị
function validOpeningHours(string $value): bool
{
    if (! preg_match('/^(\d{2}):(\d{2})–(\d{2}):(\d{2}), (.+)$/u', $value, $m)) {
        return false;
    }
    [$open, $close] = [(int) $m[1] * 60 + (int) $m[2], (int) $m[3] * 60 + (int) $m[4]];

    return (int) $m[2] < 60 && (int) $m[4] < 60
        && $open >= 6 * 60 && $close <= 22 * 60 && $open < $close
        && in_array($m[5], OPENING_DAYS, true);
}

// ---------- Chương trình chính ----------
$csvPath = $argv[1] ?? ROOT . '/tools/data/workshops.csv';
$db = null;
$inTransaction = false;

// GT 7.2: lỗi SQL ném mysqli_sql_exception → chắc chắn vào nhánh rollback
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $env = readEnv(ROOT . '/.env');
    $rows = readCsv($csvPath);

    // GT 7.2.2: mở kết nối MySQLi
    $db = new mysqli(
        envValue($env, 'DB_HOST', '127.0.0.1'),
        envValue($env, 'DB_USERNAME', 'root'),
        envValue($env, 'DB_PASSWORD'),
        envValue($env, 'DB_DATABASE', 'vcraft'),
        (int) envValue($env, 'DB_PORT', '3306'),
    );
    $db->set_charset('utf8mb4');

    // Admin duyệt = admin có id nhỏ nhất
    $result = $db->query("SELECT id FROM users WHERE role = 'admin' ORDER BY id LIMIT 1");
    $admin = $result->fetch_assoc();
    if (! $admin) {
        throw new RuntimeException('CSDL chưa có tài khoản admin nào; hãy chạy seeder trước.');
    }
    $adminId = (int) $admin['id'];

    $categoryIds = [];
    $result = $db->query('SELECT id, slug FROM categories');
    while ($category = $result->fetch_assoc()) {
        $categoryIds[$category['slug']] = (int) $category['id'];
    }

    // Bước 1: kiểm tra định dạng mọi dòng và trùng lặp trong chính tệp CSV
    $errors = [];
    $seen = ['email' => [], 'slug' => []];
    foreach ($rows as ['line' => $line, 'data' => $r]) {
        foreach (validateRow($r, $categoryIds) as $message) {
            $errors[] = "Dòng {$line}: {$message}.";
        }
        foreach (['email' => mb_strtolower($r['email']), 'slug' => $r['slug']] as $column => $value) {
            if ($value !== '' && isset($seen[$column][$value])) {
                $errors[] = "Dòng {$line}: {$column} \"{$value}\" trùng với dòng {$seen[$column][$value]} trong tệp.";
            }
            $seen[$column][$value] ??= $line;
        }
    }
    if ($errors) {
        throw new RuntimeException(implode(PHP_EOL, $errors));
    }

    // GT 7.2.5: câu lệnh chuẩn bị trước, dùng lại cho mọi dòng
    $findEmail = $db->prepare('SELECT id FROM users WHERE email = ?');
    $findSlug = $db->prepare('SELECT id FROM workshops WHERE slug = ?');
    $insertUser = $db->prepare(
        "INSERT INTO users (name, email, phone, password, role, status, created_at, updated_at)
         VALUES (?, ?, ?, ?, 'artisan', 'active', ?, ?)"
    );
    $insertWorkshop = $db->prepare(
        'INSERT INTO workshops (user_id, name, slug, owner_name, style, short_intro, family_history, address,
            latitude, longitude, opening_hours, approved_by, approved_at, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $insertCategory = $db->prepare('INSERT INTO category_workshop (workshop_id, category_id) VALUES (?, ?)');

    $bcryptCost = max(10, (int) envValue($env, 'BCRYPT_ROUNDS', '12'));
    $now = date('Y-m-d H:i:s');   // cả lô cùng một thời điểm duyệt
    $created = [];

    // GT 7.2.6: một giao tác cho cả tệp
    $db->begin_transaction();
    $inTransaction = true;

    foreach ($rows as ['line' => $line, 'data' => $r]) {
        // GT 7.2.4: SELECT kiểm tra trùng với dữ liệu đã có (kể cả dòng vừa thêm trong giao tác)
        $findEmail->bind_param('s', $r['email']);
        $findEmail->execute();
        if ($findEmail->get_result()->fetch_assoc()) {
            throw new RuntimeException("Dòng {$line}: email \"{$r['email']}\" đã có tài khoản.");
        }
        $findSlug->bind_param('s', $r['slug']);
        $findSlug->execute();
        if ($findSlug->get_result()->fetch_assoc()) {
            throw new RuntimeException("Dòng {$line}: slug \"{$r['slug']}\" đã có hộ khác dùng.");
        }

        $password = bin2hex(random_bytes(6));   // 12 ký tự, in ra 1 lần
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => $bcryptCost]);   // GT 8.2.4
        $phone = $r['phone'] !== '' ? $r['phone'] : null;

        $insertUser->bind_param('ssssss', $r['name'], $r['email'], $phone, $hash, $now, $now);
        $insertUser->execute();
        $userId = $db->insert_id;

        $openingHours = $r['opening_hours'] !== '' ? $r['opening_hours'] : null;
        $insertWorkshop->bind_param(
            'isssssssddsisss',
            $userId, $r['workshop_name'], $r['slug'], $r['owner_name'], $r['style'], $r['short_intro'],
            $r['family_history'], $r['address'], $r['latitude'], $r['longitude'], $openingHours,
            $adminId, $now, $now, $now,
        );
        $insertWorkshop->execute();
        $workshopId = $db->insert_id;

        foreach (array_unique(array_map('trim', explode('|', $r['categories']))) as $slug) {
            $categoryId = $categoryIds[$slug];
            $insertCategory->bind_param('ii', $workshopId, $categoryId);
            $insertCategory->execute();
        }

        $created[] = [$r['email'], $r['workshop_name'], $password];
    }

    $db->commit();
    $inTransaction = false;

    echo 'Đã nhập ' . count($created) . " hộ (active, đã duyệt). Mật khẩu tạm chỉ hiện MỘT lần, hãy chép lại:\n";
    foreach ($created as [$email, $workshopName, $password]) {
        echo "  {$email}  |  {$password}  |  {$workshopName}\n";
    }
    $exitCode = 0;
} catch (Throwable $e) {
    if ($inTransaction) {
        $db->rollback();
    }
    fwrite(STDERR, "LỖI – không hộ nào được thêm.\n" . $e->getMessage() . "\n");
    $exitCode = 1;
} finally {
    $db?->close();   // GT 7.2.2: đóng kết nối
}

exit($exitCode);
