<?php
session_start();
include("db.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch total expenses
$total_expense_query = $conn->prepare("SELECT SUM(amount) FROM expenses WHERE user_id = ?");
$total_expense_query->bind_param("i", $user_id);
$total_expense_query->execute();
$total_expense_query->bind_result($total_expenses);
$total_expense_query->fetch();
$total_expense_query->close();

// Fetch recent expenses
$recent_expenses_query = $conn->prepare("SELECT date, category, amount FROM expenses WHERE user_id = ? ORDER BY date DESC LIMIT 5");
$recent_expenses_query->bind_param("i", $user_id);
$recent_expenses_query->execute();
$recent_expenses_result = $recent_expenses_query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Expense Tracker</title>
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
            margin-left: 260px;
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
            margin: 30px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5ff;
        }

        .btn-outline-primary:hover {
            background-color: #6c63ff;
            color: white;
        }

        .btn-outline-danger:hover {
            background-color: #ff6b6b;
            color: white;
        }

        .table thead {
            background-color: #343a40;
            color: white;
        }
    </style>
</head>
<body>
<!-- Main Content -->
<div class="main-content">
    <h2>   Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-center">
                <h5>Total Expenses</h5>
                <h3>KES<?php echo number_format($total_expenses, 2); ?></h3>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <h5 class="text-center">Recent Expenses</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($expense = $recent_expenses_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $expense['date']; ?></td>
                                <td><?php echo $expense['category']; ?></td>
                                <td>KES<?php echo number_format($expense['amount'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if ($recent_expenses_result->num_rows == 0): ?>
                            <tr><td colspan="3" class="text-center">No recent expenses</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center gap-3">
        <a href="add_expense.php" class="btn btn-success">Add Expense</a>
        <a href="set_budget.php" class="btn btn-warning">Set Budget</a>
        <a href="view_reports.php" class="btn btn-info">View Reports</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
$recent_expenses_query->close();
?>