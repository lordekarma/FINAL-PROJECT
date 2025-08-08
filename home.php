<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$email = $_SESSION['email'] ?? '';
$profile_pic = $_SESSION['profile_pic'] ?? 'default.png';

// Dummy budget progress (replace with real DB values if needed)
$budget = 5000; // assume 5000 set as budget
$current_expense = 2300; // example total expenses
$progress = ($current_expense / $budget) * 100;
$progress = min($progress, 100);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0c3fc, #8ec5fc);
            font-family: 'Segoe UI', sans-serif;
            color: #333;
        }
        .sidebar {
            height: 100vh;
            position: fixed;
            width: 250px;
            background: #343a40;
            padding: 20px;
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
            margin-left: 270px;
            padding: 30px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: white;
        }
        .quote {
            font-size: 1.2rem;
            font-style: italic;
            color: #6c63ff;
        }
        .navbar-profile img {
            border: 2px solid #6c63ff;
        }
    </style>
</head>
<body>
<!-- Main Content -->
<div class="main-content">
    <h2>Hello, <?php echo htmlspecialchars($username); ?> 👋</h2>
    <p class="quote mt-2">"In the rustle of receipts, I hear the whispers of smart choices and future peace."</p>

    <div class="row mt-4 g-4">
        <!-- Card 1: Monthly Summary -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="mb-3">Spending Summary</h5>
                <p><strong>Total Spent:</strong>KES<?php echo number_format($current_expense, 2); ?></p>
                <p><strong>Budget Limit:</strong>KES<?php echo number_format($budget, 2); ?></p>
            </div>
        </div>

        <!-- Card 2: Budget Goal Tracker -->
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="mb-3">Budget Goal Tracker</h5>
                <div class="progress mb-2" style="height: 25px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $progress; ?>%;">
                        <?php echo round($progress); ?>%
                    </div>
                </div>
                <p class="text-muted small">Keep your spending under control to hit your savings goal!</p>
            </div>
        </div>
    </div>

    <!-- Daily Tip -->
    <div class="mt-4 alert alert-primary">
        💡 <strong>Today's Tip:</strong> Track even small expenses. KES 100 saved is still KES 100 earned!
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>