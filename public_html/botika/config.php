<?php
// ─── config.php ──────────────────────────────────────────────
// ★ EDIT THESE 4 LINES on the server to match your Hostinger MySQL credentials.
// Hostinger gives them in hPanel → Databases → MySQL Databases.
// On localhost (XAMPP) the defaults below typically work as-is.
define('DB_HOST',    'localhost');             // Hostinger: usually 'localhost'
define('DB_NAME',    'u525234982_pharmapos');             // e.g. 'u123456789_pharmapos'
define('DB_USER',    'u525234982_pharma');                  // e.g. 'u123456789_pharma'
define('DB_PASS',    '2n4EAH9gZz57RO');                      // your DB user password
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME',    'PharmaPOS');
define('APP_VERSION', '2.0.0');
define('TIMEZONE',    'Asia/Manila');

date_default_timezone_set(TIMEZONE);
if (session_status() === PHP_SESSION_NONE) session_start();

// ─── PDO singleton ───────────────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        try {
            $pdo = new PDO(
                "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET,
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                 PDO::ATTR_EMULATE_PREPARES => false]
            );
        } catch (PDOException $e) {
            http_response_code(503);
            die('<div style="font-family:sans-serif;max-width:500px;margin:80px auto;padding:30px;border:1px solid #fca5a5;background:#fff5f5;border-radius:12px">
                <h2 style="color:#dc2626">Database Error</h2>
                <p style="color:#7f1d1d">'.htmlspecialchars($e->getMessage()).'</p>
                <p style="color:#64748b;margin-top:10px">Please check your <strong>config.php</strong> credentials.</p>
                </div>');
        }
    }
    return $pdo;
}

// ─── Settings cache ──────────────────────────────────────────
function setting(string $key, string $default = ''): string {
    static $c = [];
    if (!$c) foreach (db()->query("SELECT skey,svalue FROM settings") as $r) $c[$r['skey']] = $r['svalue'];
    return $c[$key] ?? $default;
}

// ─── Helpers ─────────────────────────────────────────────────
function money(float $n): string {
    return setting('currency_symbol','PHP ') . number_format($n, 2);
}

function esc(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header("Location: $url"); exit;
}

function flash(string $type, string $msg): void {
    $_SESSION['_flash'] = compact('type','msg');
}

function popFlash(): ?array {
    if (!isset($_SESSION['_flash'])) return null;
    $f = $_SESSION['_flash']; unset($_SESSION['_flash']); return $f;
}

function auth(): void {
    if (!isset($_SESSION['uid'])) redirect(BASE_URL.'index.php');
}

function role(string ...$roles): bool {
    return in_array($_SESSION['role'] ?? '', $roles, true);
}

function requireRole(string ...$roles): void {
    if (!role(...$roles)) { flash('error','Access denied.'); redirect(BASE_URL.'pages/dashboard.php'); }
}

function uid(): int { return (int)($_SESSION['uid'] ?? 0); }

// ─── Password expiry by role ─────────────────────────────────
function passwordExpiryDays(string $role): int {
    return match($role) {
        'admin'      => 1,
        'pharmacist' => 3,
        'cashier'    => 5,
        default      => 5,
    };
}

function passwordExpiryAt(array $user): int {
    $base = $user['password_changed_at'] ?? $user['created_at'] ?? null;
    if (!$base) return 0;
    return strtotime($base) + passwordExpiryDays($user['role']) * 86400;
}

function passwordExpired(array $user): bool {
    $exp = passwordExpiryAt($user);
    return $exp > 0 ? time() >= $exp : true;
}

// ─── Number generators ───────────────────────────────────────
function nextInvoice(): string {
    $p = setting('invoice_prefix','INV');
    $n = (int)db()->query("SELECT COUNT(*)+1 FROM sales")->fetchColumn();
    return "$p-".date('Ymd')."-".str_pad($n,4,'0',STR_PAD_LEFT);
}
function nextPO(): string {
    $p = setting('po_prefix','PO');
    $n = (int)db()->query("SELECT COUNT(*)+1 FROM purchases")->fetchColumn();
    return "$p-".date('Ymd')."-".str_pad($n,4,'0',STR_PAD_LEFT);
}
function nextRX(): string {
    $p = setting('rx_prefix','RX');
    $n = (int)db()->query("SELECT COUNT(*)+1 FROM prescriptions")->fetchColumn();
    return "$p-".date('Ymd')."-".str_pad($n,5,'0',STR_PAD_LEFT);
}

// ─── Inventory log ───────────────────────────────────────────
function logInventory(int $productId, string $type, int $change, string $ref='', string $note=''): void {
    $p = db()->prepare("SELECT quantity FROM products WHERE id=?");
    $p->execute([$productId]);
    $before = (int)$p->fetchColumn();
    $after  = $before + $change;
    db()->prepare("INSERT INTO inventory_logs (product_id,user_id,type,reference,qty_before,qty_change,qty_after,note) VALUES (?,?,?,?,?,?,?,?)")
       ->execute([$productId, uid(), $type, $ref, $before, $change, $after, $note]);
}

// ─── Activity log ────────────────────────────────────────────
function logActivity(string $action, string $details = ''): void {
    if (!uid()) return;
    db()->prepare("INSERT INTO activity_log (user_id,action,details,ip) VALUES (?,?,?,?)")
       ->execute([uid(), $action, $details, $_SERVER['REMOTE_ADDR'] ?? '']);
}

// ─── JSON response ───────────────────────────────────────────
function json(bool $ok, string $msg = '', array $data = []): never {
    header('Content-Type: application/json');
    echo json_encode(['success'=>$ok,'message'=>$msg,...$data]);
    exit;
}

// ─── Base URL ────────────────────────────────────────────────
// Derive from the filesystem location of config.php relative to DOCUMENT_ROOT
// so it works whether deployed at the doc root or in a subdirectory.
(function () {
    $fsRoot  = str_replace('\\', '/', __DIR__);
    $docRoot = isset($_SERVER['DOCUMENT_ROOT'])
        ? str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], "/\\"))
        : '';
    if ($docRoot !== '' && str_starts_with($fsRoot, $docRoot)) {
        $url = substr($fsRoot, strlen($docRoot));
        define('BASE_URL', rtrim($url, '/') . '/');
    } else {
        define('BASE_URL', '/');
    }
})();
