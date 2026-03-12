<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $target_weight = $_POST['target_weight'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $user_id = $_SESSION['UserID'];

    $stmt = $conn->prepare("INSERT INTO Goal (Target_Weight, Start_Date, End_Date, UserID) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("dssi", $target_weight, $start_date, $end_date, $user_id);

    if ($stmt->execute()) {
        header("Location: dashboard.php?success=Goal set successfully");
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
    <title>Set Goal - Project Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content fade-in">
            <header class="header">
                <div class="welcome-text">
                    <h1>Set a Goal</h1>
                    <p>Define your targets.</p>
                </div>
            </header>

            <div class="auth-card" style="max-width: 600px; margin: 0 auto;">
                <form action="goals.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Target Weight (kg)</label>
                        <input type="number" name="target_weight" class="form-control" step="0.1" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo date('Y-m-d'); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Target Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Set Goal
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