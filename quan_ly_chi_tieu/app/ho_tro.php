<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function csrf_token(): string { if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['_csrf'] ?? '', $_POST['_csrf'] ?? '')) { http_response_code(419); exit('Phiên làm việc hết hạn. Vui lòng tải lại trang.'); } }
function money($amount): string { return number_format((float)$amount, 0, ',', '.') . ' đ'; }
function flash(string $key, ?string $message = null): ?string { if ($message !== null) { $_SESSION['_flash'][$key] = $message; return null; } $v = $_SESSION['_flash'][$key] ?? null; unset($_SESSION['_flash'][$key]); return $v; }
function current_user(PDO $pdo): array { $st=$pdo->prepare('SELECT id, full_name, username, email, role, status FROM users WHERE id=?'); $st->execute([$_SESSION['user_id']]); return $st->fetch() ?: []; }
function require_admin(PDO $pdo): array { $u=current_user($pdo); if (($u['role'] ?? '') !== 'admin') { http_response_code(403); exit('Bạn không có quyền truy cập.'); } return $u; }
