<?php
// This initializes a NEW disposable database. It refuses a normal app database.
require __DIR__ . '/../helpers.php';
function check(bool $condition, string $message): void { if (!$condition) throw new RuntimeException($message); }
$database = getenv('EXPENSE_TEST_DATABASE') ?: '';
if (!preg_match('/^[a-z0-9_]+_test$/D', $database)) throw new RuntimeException('Set EXPENSE_TEST_DATABASE to a new disposable database ending in _test.');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$con = new mysqli(getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', $database, (int)(getenv('DB_PORT') ?: 3306));
$con->set_charset('utf8mb4');
check($con->query('SHOW TABLES')->num_rows === 0, 'Use an empty disposable database; existing tables will not be replaced.');
$con->multi_query(file_get_contents(__DIR__ . '/../PersonalExpenseTracker.sql'));
do { if ($result = $con->store_result()) $result->free(); } while ($con->more_results() && $con->next_result());
$hash = password_hash('demo-password', PASSWORD_DEFAULT);
db_query('INSERT INTO users (firstname, lastname, email, password) VALUES (?, ?, ?, ?)', ["O'Reilly", '<b>Example</b>', 'first@example.test', $hash]);
$first = $con->insert_id;
db_query('INSERT INTO users (firstname, lastname, email, password) VALUES (?, ?, ?, ?)', ['Second', 'Example', 'second@example.test', $hash]);
$second = $con->insert_id;
$user = db_query('SELECT * FROM users WHERE user_id = ?', [$first])->fetch_assoc();
check($user['firstname'] === "O'Reilly", 'Prepared names should retain quotes as data.');
check(password_verify('demo-password', $user['password']), 'The schema must hold the complete password hash.');
check(e($user['lastname']) === '&lt;b&gt;Example&lt;/b&gt;', 'User text must be escaped when rendered.');
try {
    db_query('INSERT INTO users (firstname, lastname, email, password) VALUES (?, ?, ?, ?)', ['Duplicate', 'Example', 'first@example.test', $hash]);
    throw new RuntimeException('Duplicate email was accepted.');
} catch (mysqli_sql_exception $error) { check($error->getCode() === 1062, 'Expected the unique-email constraint.'); }
db_query('INSERT INTO expenses (user_id, expense, expensedate, expensecategory) VALUES (?, ?, ?, ?)', [$first, '12.50', '2026-01-31', 'Food']);
$expense = $con->insert_id;
db_query('UPDATE expenses SET expense = ? WHERE expense_id = ? AND user_id = ?', ['99.99', $expense, $second]);
check($con->affected_rows === 0, 'Another user must not update the expense.');
check(db_query('SELECT expense FROM expenses WHERE expense_id = ?', [$expense])->fetch_assoc()['expense'] === '12.50', 'Cents must survive storage.');
db_query('UPDATE expenses SET expense = ? WHERE expense_id = ? AND user_id = ?', ['13.25', $expense, $first]);
check(db_query('SELECT expense FROM expenses WHERE expense_id = ?', [$expense])->fetch_assoc()['expense'] === '13.25', 'Owner should be able to update cents.');
db_query('DELETE FROM expenses WHERE expense_id = ? AND user_id = ?', [$expense, $second]);
check($con->affected_rows === 0, 'Another user must not delete the expense.');
db_query('DELETE FROM expenses WHERE expense_id = ? AND user_id = ?', [$expense, $first]);
check($con->affected_rows === 1, 'Owner deletion should work.');
echo "Disposable MySQL schema, prepared data, password storage, cents and ownership checks passed.\n";
