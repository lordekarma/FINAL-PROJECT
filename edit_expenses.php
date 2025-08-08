<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $expense_id = $_GET['id'];

    // Fetch the expense details to pre-fill the form
    $stmt = $conn->prepare("SELECT * FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $expense_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // If no expense found for the given ID
        header("Location: manage-expenses.php");
        exit();
    }

    $expense = $result->fetch_assoc();
    $date = $expense['date'];
    $amount = $expense['amount'];
    $category = $expense['category'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];

    // Update the expense
    $stmt = $conn->prepare("UPDATE expenses SET date = ?, amount = ?, category = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sdssi", $date, $amount, $category, $expense_id, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage-expenses.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Expense</title>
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
            margin: 30px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-outline-primary:hover {
            background-color: #6c63ff;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Edit Expense Form -->
    <div class="card">
        <h4 class="mb-4">Edit Expense</h4>
        <form method="POST" action="edit-expense.php?id=<?= $expense_id; ?>">
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($date); ?>" required>
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label">Amount (KES)</label>
                <input type="number" class="form-control" id="amount" name="amount" value="<?= htmlspecialchars($amount); ?>" required>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <input type="text" class="form-control" id="category" name="category" value="<?= htmlspecialchars($category ?? ''); ?>" required>
            </div>
            <button type="submit" class="btn btn-outline-primary">Save Changes</button>
            <a href="manage-expenses.php" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>

</div> <!-- End of main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
if (isset($stmt)) {
    $stmt->close();
}
?>