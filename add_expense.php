<?php
include('session.php');
$update = isset($_GET['edit']); $del = isset($_GET['delete']);
$expenseamount = ''; $expensedate = date('Y-m-d'); $expensecategory = ''; $error = '';
$id = null;
if ($update || $del) {
    $id = filter_var($_GET[$update ? 'edit' : 'delete'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) { http_response_code(400); exit('Invalid expense ID.'); }
    $record = db_query('SELECT * FROM expenses WHERE user_id = ? AND expense_id = ?', [$userid, $id])->fetch_assoc();
    if (!$record) { http_response_code(404); exit('Expense not found for this account.'); }
    $expenseamount = $record['expense']; $expensedate = $record['expensedate']; $expensecategory = $record['expensecategory'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete']) && $del) {
        db_query('DELETE FROM expenses WHERE user_id = ? AND expense_id = ?', [$userid, $id]); redirect('manage_expense.php');
    }
    $expenseamount = (string)($_POST['expenseamount'] ?? ''); $expensedate = (string)($_POST['expensedate'] ?? ''); $expensecategory = (string)($_POST['expensecategory'] ?? '');
    $category = db_query('SELECT category_id FROM expense_categories WHERE category_name = ?', [$expensecategory])->fetch_assoc();
    if (!valid_amount($expenseamount) || !valid_date($expensedate) || !$category) $error = 'Enter a positive amount up to 999999.99, a valid date, and a listed category.';
    elseif (isset($_POST['update']) && $update) {
        db_query('UPDATE expenses SET expense = ?, expensedate = ?, expensecategory = ? WHERE user_id = ? AND expense_id = ?', [$expenseamount, $expensedate, $expensecategory, $userid, $id]); redirect('manage_expense.php');
    } elseif (isset($_POST['add']) && !$update && !$del) {
        db_query('INSERT INTO expenses (user_id, expense, expensedate, expensecategory) VALUES (?, ?, ?, ?)', [$userid, $expenseamount, $expensedate, $expensecategory]); redirect('manage_expense.php');
    } else { http_response_code(400); exit('Invalid expense operation.'); }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Expense Manager - Dashboard</title>
    

    <!-- Bootstrap core CSS -->
        <link href="css/bootstrap.css" rel="stylesheet">

        <!-- Custom styles for this template -->
        <link href="css/style.css" rel="stylesheet">

    <!-- Feather JS for Icons -->
    <script src="js/feather.min.js"></script>
<style>
    .try {
  font-size: 28px; /* Adjust the font size as needed */
  color: #333;    /* Adjust the color as needed */
  padding: 15px 70px 5px 0px;   /* Adjust the padding as needed */
}
</style>
</head>

<body>

    <div class="d-flex" id="wrapper">

        <!-- Sidebar -->
    <div class="border-right" id="sidebar-wrapper">
      <div class="user">
        <img class="img img-fluid rounded-circle" src="uploads\default_profile.png" width="120">
        <h5><?php echo e($username); ?></h5>
        <p><?php echo e($useremail); ?></p>
      </div>
      <div class="sidebar-heading">Management</div>
      <div class="list-group list-group-flush">
        <a href="index.php" class="list-group-item list-group-item-action"><span data-feather="home"></span> Dashboard</a>
        <a href="add_expense.php" class="list-group-item list-group-item-action sidebar-active"><span data-feather="plus-square"></span> Add Expenses</a>
        <a href="manage_expense.php" class="list-group-item list-group-item-action "><span data-feather="dollar-sign"></span> Manage Expenses</a>
        <a href="expensereport.php" class="list-group-item list-group-item-action"><span data-feather="file-text"></span> Expense Report</a>
      </div>
      <div class="sidebar-heading">Settings </div>
      <div class="list-group list-group-flush">
        <a href="profile.php" class="list-group-item list-group-item-action "><span data-feather="user"></span> Profile</a>
        <a href="logout.php" class="list-group-item list-group-item-action "><span data-feather="power"></span> Logout</a>
      </div>
    </div>
    <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">

            <nav class="navbar navbar-expand-lg navbar-light  border-bottom">


                <button class="toggler" type="button" id="menu-toggle" aria-expanded="false">
                    <span data-feather="menu"></span>
                </button>
                <div class="col-md-12 text-center">
    <h3 class="try">Add Your Daily Expenses</h3>
</div>

                <hr>                        
            </nav>

            <div class="container">
                <?php if ($error): ?><p role="alert"><?php echo e($error); ?></p><?php endif; ?>
               
                <div class="row ">

                    <div class="col-md-3"></div>

                    <div class="col-md" style="margin:0 auto;">
                        <form action="" method="POST"><?php echo csrf_field(); ?>
                            <div class="form-group row" style="margin-top: 20px;">
                                <label for="expenseamount" class="col-sm-6 col-form-label"><b>Enter Amount</b></label>
                                <div class="col-md-6">
                                    <input type="number" min="0.01" max="999999.99" step="0.01" class="form-control col-sm-12" value="<?php echo e($expenseamount); ?>" id="expenseamount" name="expenseamount" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="expensedate" class="col-sm-6 col-form-label"><b>Date</b></label>
                                <div class="col-md-6">
                                    <input type="date" class="form-control col-sm-12" value="<?php echo e($expensedate); ?>" name="expensedate" id="expensedate" required>
                                </div>
                            </div>
<fieldset class="form-group">
    <div class="row">
        <label class="col-form-label col-sm-6 pt-0"><b>Category</b></label>
        <div class="col-md">
            <select class="form-control" id="expensecategory" name="expensecategory" required>
                <?php
                $categories_query = "SELECT * FROM expense_categories";
                $categories_result = mysqli_query($con, $categories_query);

                while ($row = mysqli_fetch_assoc($categories_result)) {
                    $category_name = $row['category_name'];
                    $safe_category = e($category_name);
                    $selected = ($category_name === $expensecategory) ? 'selected' : '';
                    echo "<option value=\"$safe_category\" $selected>$safe_category</option>";
                }
                ?>
            </select>
        </div>
    </div>
</fieldset>

                            <div class="form-group row">
                                <div class="col-md-12 text-right">
                                    <?php if ($update == true) : ?>
                                        <button class="btn btn-lg btn-block btn-warning" style="border-radius: 0%;" type="submit" name="update">Update</button>
                                    <?php elseif ($del == true) : ?>
                                        <button class="btn btn-lg btn-block btn-danger" style="border-radius: 0%;" type="submit" name="delete">Delete</button>
                                    <?php else : ?>
                                        <button type="submit" name="add" class="btn btn-lg btn-block btn-success" style="border-radius: 0%;">Add Expense</button>
                                    <?php endif ?>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-md-3"></div>
                    
                </div>
            </div>
        </div>
        <!-- /#page-content-wrapper -->

    </div>
    <!-- /#wrapper -->
     <!-- Bootstrap core JavaScript -->
  <script src="js/jquery.slim.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/Chart.min.js"></script>    
  <script src="js/popper.min.js"></script>  
    <!-- Menu Toggle Script -->
    <script>
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });
    </script>
    <script>
        feather.replace();
    </script>
    <script>

    </script>
</body>
</html>