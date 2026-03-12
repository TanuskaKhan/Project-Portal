<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $meal_type = $_POST['meal_type'];
    $calories = $_POST['calories'];
    $cost = $_POST['cost'];
    $user_id = $_SESSION['UserID'];

    $stmt = $conn->prepare("INSERT INTO Meal_log (Date, Meal_type, Total_calorie, Total_cost, UserID) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssidi", $date, $meal_type, $calories, $cost, $user_id);

    if ($stmt->execute()) {
        header("Location: dashboard.php?success=Meal logged successfully");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Meal - Project Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content fade-in">
            <header class="header">
                <div class="welcome-text">
                    <h1>Log a Meal</h1>
                    <p>Track your nutrition.</p>
                </div>
            </header>

            <div class="auth-card" style="max-width: 600px; margin: 0 auto;">
                <form action="log_meal.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Meal Type</label>
                        <select name="meal_type" class="form-control">
                            <option value="Breakfast">Breakfast</option>
                            <option value="Lunch">Lunch</option>
                            <option value="Dinner">Dinner</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Total Calories (kcal)</label>
                        <input type="number" name="calories" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Cost ($)</label>
                        <input type="number" name="cost" class="form-control" step="0.01" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Save Log
                    </button>
                    <a href="dashboard.php" class="btn"
                        style="margin-top: 1rem; background-color: transparent; border: 1px solid var(--border-color); color: var(--text-color);">Cancel</a>
                </form>
            </div>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>

</html>