<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();

$host = 'localhost';
$db   = 'db_voting_kakang_senduk';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config/koneksi.php dan pastikan MySQL aktif. Detail: ' . htmlspecialchars($e->getMessage()));
}

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $url): never {
    header("Location: {$url}");
    exit;
}
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
            http_response_code(419);
            exit('Permintaan tidak valid. Muat ulang halaman dan coba lagi.');
        }
    }
}
function is_logged_in(): bool { return isset($_SESSION['user']); }
function is_admin(): bool { return is_logged_in() && $_SESSION['user']['role'] === 'admin'; }
function require_login(): void {
    if (!is_logged_in()) { flash('warning', 'Silakan login terlebih dahulu.'); redirect('../auth/login.php'); }
}
function require_admin(): void {
    if (!is_admin()) { flash('danger', 'Halaman hanya dapat diakses administrator.'); redirect('../auth/login.php'); }
}
function active_period(PDO $pdo): ?array {
    $stmt = $pdo->query("SELECT * FROM periode_voting WHERE status='Aktif' AND NOW() BETWEEN tanggal_mulai AND tanggal_selesai ORDER BY id DESC LIMIT 1");
    return $stmt->fetch() ?: null;
}
function has_voted(PDO $pdo, int $userId, string $category): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM voting WHERE user_id=? AND kategori=?");
    $stmt->execute([$userId, $category]);
    return (int)$stmt->fetchColumn() > 0;
}
