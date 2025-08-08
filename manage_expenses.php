<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$username = $_SESSION['name'] ?? 'Guest';
$email = $_SESSION['email'] ?? 'Not Provided';

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_expenses.php");
    exit();
}

$stmt = $conn->prepare("SELECT id, date, amount, category FROM expenses WHERE user_id = ? ORDER BY date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Expenses</title>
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
    <!-- Expenses Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Amount (KES)</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['date']); ?></td>
                        <td>KES<?= htmlspecialchars($row['amount']); ?></td>
                        <td><?= htmlspecialchars($row['category']); ?></td>
                        <td>
                            <a href="edit-expense.php?id=<?= $row['id']; ?>" class="btn btn-outline-primary btn-sm me-1">✏️ Edit</a>
                            <a href="manage-expenses.php?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure to delete this?');" class="btn btn-outline-danger btn-sm">🗑️ Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($i === 1): ?>
                        <tr><td colspan="5" class="text-center text-muted">No expenses found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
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