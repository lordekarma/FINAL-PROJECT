<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$current_month = date('Y-m');
$budget = '';
$income = 0;
$total_expense = 0;
$balance = 0;
$message = '';
$alert = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $budget = $_POST['budget'];
    $income = $_POST['income'];

    if (!empty($budget) && is_numeric($budget)) {
        $check = $conn->prepare("SELECT * FROM budgets WHERE user_id = ? AND month_year = ?");
        $check->bind_param("is", $user_id, $current_month);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $update = $conn->prepare("UPDATE budgets SET amount = ? WHERE user_id = ? AND month_year = ?");
            $update->bind_param("dis", $budget, $user_id, $current_month);
            $update->execute();
        } else {
            $insert = $conn->prepare("INSERT INTO budgets (user_id, month_year, amount) VALUES (?, ?, ?)");
            $insert->bind_param("isd", $user_id, $current_month, $budget);
            $insert->execute();
        }
    }

    if (!empty($income) && is_numeric($income)) {
        $check = $conn->prepare("SELECT * FROM incomes WHERE user_id = ? AND DATE_FORMAT(date, '%Y-%m') = ?");
        $check->bind_param("is", $user_id, $current_month);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $update = $conn->prepare("UPDATE incomes SET amount = ? WHERE user_id = ? AND DATE_FORMAT(date, '%Y-%m') = ?");
            $update->bind_param("dis", $income, $user_id, $current_month);
            $update->execute();
        } else {
            $insert = $conn->prepare("INSERT INTO incomes (user_id, amount, date) VALUES (?, ?, NOW())");
            $insert->bind_param("id", $user_id, $income);
            $insert->execute();
        }

        
        $message = "Income and Budget saved successfully!";
$budget = '';
$income = '';

    } else {
        $message = "Please enter a valid income.";
    }
}

// Fetch budget
$stmt = $conn->prepare("SELECT amount FROM budgets WHERE user_id = ? AND month = ? AND year = ?");
$stmt->bind_param("iss", $user_id, $month, $year);
$stmt->execute();
$stmt->bind_result($fetched_budget);
if ($stmt->fetch()) {
    $budget = $fetched_budget;
}
$stmt->close();

// Fetch income
$inc_stmt = $conn->prepare("SELECT SUM(amount) FROM incomes WHERE user_id = ? AND DATE_FORMAT(date, '%Y-%m') = ?");
$inc_stmt->bind_param("is", $user_id, $current_month);
$inc_stmt->execute();
$inc_stmt->bind_result($income_result);
if ($inc_stmt->fetch()) {
    $income = $income_result ?: 0;
}
$inc_stmt->close();

// Fetch expenses
$exp_stmt = $conn->prepare("SELECT SUM(amount) FROM expenses WHERE user_id = ? AND DATE_FORMAT(date, '%Y-%m') = ?");
$exp_stmt->bind_param("is", $user_id, $current_month);
$exp_stmt->execute();
$exp_stmt->bind_result($expense_result);
if ($exp_stmt->fetch()) {
    $total_expense = $expense_result ?: 0;
}
$exp_stmt->close();

$balance = $income - $total_expense;
if ($budget && $total_expense > $budget) {
    $alert = "Expenses exceeded your set budget!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set Budget</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #a8c0ff, #d3eaff);
            color: #333;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            height: 100vh;
            position: fixed;
            width: 250px;
            background: #343a40;
            padding: 20px;
        }

        .sidebar h4 {
            color: #6cb2ff;
            margin-bottom: 30px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background: #495057;
        }

        .main-content {
            margin-left: 250px;
        }

        .top-navbar {
            background-color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 20px;
            margin: 40px auto;
            width: 500px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
<!-- Main Content -->
<div class="main-content">
    <div class="card">
        <h4 class="text-center mb-4"><?= date('F Y') ?> Budget</h4>

        <?php if (!empty($message)) : ?>
            <div class="alert alert-info"><?= $message ?></div>
        <?php endif; ?>

        <?php if (!empty($alert)) : ?>
            <div class="alert alert-warning"><?= $alert ?></div>
        <?php endif; ?>

        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Stored Monthly Income:</strong> KES<?= number_format((float)$income, 2) ?></li>
            <li class="list-group-item"><strong>Expenses for <?= date('F Y') ?>:</strong> KES<?= number_format((float)$total_expense, 2) ?></li>
            <li class="list-group-item <?= $balance < 0 ? 'text-danger' : 'text-success' ?>">
                <strong>Remaining Balance:</strong> <?= number_format((float)$balance, 2) ?>
                <?php if ($balance < 0): ?>
                    <span class="badge bg-danger ms-2">Over Budget!</span>
                <?php endif; ?>
            </li>
        </ul>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label"><strong>Update Monthly Income (KES)</strong></label>
               <input type="number" name="income" step="100" value="<?= ($_SERVER['REQUEST_METHOD'] === 'POST') ? '' : htmlspecialchars($income) ?>" class="form-control" required>

            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Set Monthly Budget (KES)</strong></label>
                <input type="number" name="budget" step="100" value="<?= htmlspecialchars($budget) ?>" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Save Budget</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Hide alert message after 3 seconds
    setTimeout(() => {
        const alertBox = document.querySelector('.alert-info');
        if (alertBox) {
            alertBox.style.display = 'none';
        }
    }, 3000);
</script>

</body>
</html>