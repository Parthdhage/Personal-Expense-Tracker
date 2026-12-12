<?php
require_once __DIR__ . '/config.php';
if (empty($_SESSION['user_id'])) redirect('login.php');
$result = db_query('SELECT user_id, firstname, lastname, email FROM users WHERE user_id = ?', [(int)$_SESSION['user_id']]);
$user = $result->fetch_assoc();
if (!$user) { $_SESSION = []; session_destroy(); redirect('login.php'); }
$userid = (int)$user['user_id'];
$firstname = $user['firstname']; $lastname = $user['lastname'];
$username = $firstname . ' ' . $lastname; $useremail = $user['email'];
$userprofile = 'uploads/default_profile.png';
