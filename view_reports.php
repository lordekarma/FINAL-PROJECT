<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch the expenses grouped by category
$stmt = $conn->prepare("SELECT category, SUM(amount) as total_amount FROM expenses WHERE user_id = ? GROUP BY category");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$categories = [];
$amounts = [];

while ($row = $result->fetch_assoc()) {
    $categories[] = $row['category'];
    $amounts[] = $row['total_amount'];
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    </style>
</head>
<body>
<h1>Expense Report</h1>

<?php if (!empty($categories)): ?>
    <table border="1" cellpadding="5">
        <tr><th>Category</th><th>Total Amount</th></tr>
        <?php foreach ($categories as $index => $cat): ?>
            <tr>
                <td><?= htmlspecialchars($cat) ?></td>
                <td><?= htmlspecialchars($amounts[$index]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>No expenses found.</p>
<?php endif; ?>

<script>
    // Data for the chart
    var categories = <?php echo json_encode($categories); ?>;
    var amounts = <?php echo json_encode($amounts); ?>;

    // Create the chart
    var ctx = document.getElementById('expenseChart').getContext('2d');
    var expenseChart = new Chart(ctx, {
        type: 'bar', // 'line', 'bar', 'pie', etc.
        data: {
            labels: categories,
            datasets: [{
                label: 'Total Expenses (KES)',
                data: amounts,
                backgroundColor: 'rgba(54, 162, 235, 0.2)', // Blue with opacity
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            responsive: true
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>