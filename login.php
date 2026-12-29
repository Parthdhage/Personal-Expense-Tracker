<?php
require('config.php');
$errormsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login_retry_after($_SESSION, time()) > 0) {
        http_response_code(429);
        $errormsg = 'Too many attempts. Wait before trying again.';
    } else {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $user = db_query('SELECT user_id, password FROM users WHERE email = ?', [$email])->fetch_assoc();
    if ($user && matches_password($password, $user['password'])) {
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            db_query('UPDATE users SET password = ? WHERE user_id = ?', [password_hash($password, PASSWORD_DEFAULT), (int)$user['user_id']]);
        }
        clear_login_failures($_SESSION);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['user_id']; unset($_SESSION['csrf']);
        redirect('index.php');
    }
    record_login_failure($_SESSION, time());
    $errormsg = 'Email or password is incorrect.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Login</title>

  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.css" rel="stylesheet">
  <style>
    .login-form {
      width: 340px;
      margin: 50px auto;
      font-size: 15px;
    }

    .login-form form {
      margin-bottom: 15px;
      background: #fff;
      box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
      padding: 30px;
      border: 1px solid #ddd;
    }

    .login-form h2 {
      color: #636363;
      margin: 0 0 15px;
      position: relative;
      text-align: center;
    }

    .login-form h2:before {
      left: 0;
    }

    .login-form h2:after {
      right: 0;
    }

    .login-form .hint-text {
      color: #999;
      margin-bottom: 30px;
      text-align: center;
    }

    .login-form a:hover {
      text-decoration: none;
    }

    .form-control,
    .btn {
      min-height: 38px;
      border-radius: 2px;
    }

    .btn {
      font-size: 15px;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <div class="login-form">
    <form action="" method="POST" autocomplete="off"><?php echo csrf_field(); ?>
      <h2 class="text-center">Personal Expense Tracker</h2>
      <p class="hint-text">Login Panel</p>
      <?php if ($errormsg): ?><p role="alert"><?php echo e($errormsg); ?></p><?php endif; ?>
      <div class="form-group">
        <input type="text" name="email" autocomplete="username" class="form-control" placeholder="Email" required="required">
      </div>
      <div class="form-group">
        <input type="password" name="password" autocomplete="current-password" class="form-control" placeholder="Password" required="required">
      </div>
      <div class="form-group">
        <button type="submit" class="btn btn-success btn-block" style="border-radius:0%;">Login</button>
      </div>
    </form>
    <p class="text-center">Don't have an account?<a href="register.php" class="text-danger"> Register Here</a></p>
  </div>
</body>
<!-- Bootstrap core JavaScript -->

<script src="js/bootstrap.min.js"></script>
<script src="js/feather.min.js"></script>
<!-- Menu Toggle Script -->
<script>
  $("#menu-toggle").click(function(e) {
    e.preventDefault();
    $("#wrapper").toggleClass("toggled");
  });
</script>
<script>
  feather.replace()
</script>

</html>