<?php
session_start();
include("db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = isset($_POST['description']) ? $_POST['description'] : '';

    if (!empty($date) && !empty($category) && !empty($amount) && is_numeric($amount)) {
        $stmt = $conn->prepare("INSERT INTO expenses (user_id, date, category, amount, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issds", $user_id, $date, $category, $amount, $description);

        if ($stmt->execute()) {
            $_SESSION['message'] = 'Expense added successfully!';
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = 'Error adding expense. Try again!';
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = 'Please enter valid details.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Expense</title>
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
    margin: 40px auto; /* auto left-right margin for horizontal center */
    width: 500px;       /* reduced width */
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
}


        .btn-outline-success:hover {
            background-color: #6c63ff;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Add Expense Form -->
    <div class="card">
        <h4 class="mb-4">Add New Expense</h4>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" class="form-control" name="date" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select class="form-select" name="category" required>
                    <option value="">Select Category</option>
                    <option value="Medicine">Medicine</option>
                    <option value="Food">Food</option>
                    <option value="Bills and Recharges">Bills and Recharges</option>
                    <option value="Entertainment">Entertainment</option>
                    <option value="Clothings">Clothings</option>
                    <option value="Rent">Rent</option>
                    <option value="Household Items">Household Items</option>
                    <option value="Others">Others</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Amount (KES)</label>
                <input type="number" class="form-control" name="amount" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description (Optional)</label>
                <textarea class="form-control" name="description" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-outline-success">Add Expense</button>
            <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>

</div> <!-- End of main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>