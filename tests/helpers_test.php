<?php
require __DIR__ . '/../helpers.php';
function check(bool $condition, string $message): void { if (!$condition) throw new RuntimeException($message); }
check(e('<script>') === '&lt;script&gt;', 'HTML output must be escaped');
check(valid_date('2024-02-29'), 'Leap day should be valid');
check(!valid_date('2025-02-29'), 'Impossible dates must be rejected');
foreach (['-1', '0', '12.345', '1e4', "1' OR 1=1"] as $amount) check(!valid_amount($amount), 'Invalid amount: ' . $amount);
check(valid_amount('12.50'), 'Two decimal amounts should work');
$password = 'correct-demo-password'; $hash = password_hash($password, PASSWORD_DEFAULT);
check(matches_password($password, $hash), 'Modern password verification');
check(!matches_password('wrong', $hash), 'Wrong password must fail');
check(matches_password($password, md5($password)), 'Legacy login migration path');
check(!matches_password('wrong', md5($password)), 'Wrong legacy password must fail');
start_session(); $token = csrf_token();
check(valid_csrf($token), 'Own token must validate'); check(!valid_csrf('bad'), 'Foreign token must fail');
$attempts = [];
for ($i = 0; $i < 4; $i++) record_login_failure($attempts, 100);
check(login_retry_after($attempts, 100) === 0, 'Four failures should not block');
record_login_failure($attempts, 100);
check(login_retry_after($attempts, 100) === 2, 'Fifth failure should trigger backoff');
for ($i = 0; $i < 15; $i++) record_login_failure($attempts, 100);
check(login_retry_after($attempts, 100) === 60, 'Backoff should be capped');
check(login_retry_after($attempts, 161) === 0, 'Expired backoff should allow retry');
clear_login_failures($attempts);
check($attempts === [], 'Successful login clears retry tracking');
echo "Helper checks passed.\n";
