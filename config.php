<?php
require_once __DIR__ . '/helpers.php';
start_session();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !valid_csrf($_POST['csrf'] ?? null)) {
    http_response_code(403); exit('The form expired. Go back, refresh the page, and try again.');
}
$settings = ['host' => '127.0.0.1', 'port' => 3306, 'user' => 'root', 'password' => '', 'database' => 'dailyexpense'];
if (is_file(__DIR__ . '/config.local.php')) $settings = array_replace($settings, require __DIR__ . '/config.local.php');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $con = new mysqli($settings['host'], $settings['user'], $settings['password'], $settings['database'], (int)$settings['port']);
    $con->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage()); http_response_code(503);
    exit('Database unavailable. Check config.local.php and import the supplied schema.');
}
