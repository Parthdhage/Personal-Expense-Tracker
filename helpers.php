<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function start_session(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
        session_start();
    }
}
function csrf_token(): string {
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function valid_csrf($value): bool { return is_string($value) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $value); }
function db_query(string $sql, array $values = []) { global $con; return $con->execute_query($sql, $values); }
function valid_date(string $value): bool {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}
function valid_amount(string $value): bool {
    return preg_match('/^\d{1,6}(\.\d{1,2})?$/D', $value) === 1 && (float)$value > 0;
}
function valid_password(string $value): bool { return strlen($value) >= 8 && strlen($value) <= 72; }
function matches_password(string $password, string $stored): bool {
    // Only for migration of the original demo accounts; new passwords always use password_hash.
    if (preg_match('/^[a-f0-9]{32}$/iD', $stored)) return hash_equals(strtolower($stored), md5($password));
    return password_verify($password, $stored);
}
function redirect(string $path): never { header('Location: ' . $path, true, 303); exit; }

function login_retry_after(array $session, int $now): int {
    return max(0, (int)($session['login_retry_at'] ?? 0) - $now);
}
function record_login_failure(array &$session, int $now): void {
    $count = min(10, (int)($session['login_failures'] ?? 0) + 1);
    $session['login_failures'] = $count;
    if ($count >= 5) $session['login_retry_at'] = $now + min(60, 2 ** ($count - 4));
}
function clear_login_failures(array &$session): void {
    unset($session['login_failures'], $session['login_retry_at']);
}
