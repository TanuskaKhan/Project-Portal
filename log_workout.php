<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

// Fetch Workouts for Dropdown
$workouts = $conn->query("SELECT * FROM Workout");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $workout_id = $_POST['workout_id'];
    $duration = $_POST['duration']; // Minutes
    $user_id = $_SESSION['UserID'];

    // Get Calorie Rate
    $rateQuery = $conn->query("SELECT CalorieBurnRate FROM Workout WHERE WorkoutID = $workout_id");
    $rateRow = $rateQuery->fetch_assoc();
    $rate = $rateRow['CalorieBurnRate'];

    // Calculate Total Calories
    // Rate is usually per minute or per hour? Assuming existing data is per minute for simplicity or adjusting logic.
    // Given sample data like 10.0 for running, likely high if per minute (600/hr). Matches high intensity.
    $calories_burned = $duration * $rate;

    $stmt = $conn->prepare("INSERT INTO Workout_Log (Date, UserID, WorkoutID, Duration, CaloriesBurned) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("siiid", $date, $user_id, $workout_id, $duration, $calories_burned);

    if ($stmt->execute()) {
        header("Location: dashboard.php?success=Workout logged successfully");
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
    <title>Log Workout - Project Portal</title>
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
                    <h1>Log a Workout</h1>
                    <p>Track your exercise.</p>
                </div>
            </header>

            <div class="auth-card" style="max-width: 600px; margin: 0 auto;">
                <form action="log_workout.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Workout Type</label>
                        <select name="workout_id" class="form-control">
                            <?php while ($row = $workouts->fetch_assoc()): ?>
                                <option value="<?php echo $row['WorkoutID']; ?>">
                                    <?php echo htmlspecialchars($row['Name']) . " (" . $row['Type'] . ")"; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Duration (minutes)</label>
                        <input type="number" name="duration" class="form-control" value="30" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Save Log
                    </button>
                    <a href="dashboard.php" class="btn"
                        style="margin-top: 1rem; background-color: transparent; border: 1px solid var(--border-color); color: var(--text-color);">Cancel</a>
                </form>
            </div>

            <!-- Workout History -->
            <div class="table-container" style="max-width: 800px; margin: 2rem auto;">
                <div class="table-header">
                    <h3>Your Workout History</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Workout</th>
                                <th>Duration</th>
                                <th>Calories Burnt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $user_id = $_SESSION['UserID'];
                            $stmt = $conn->prepare("SELECT w.Name, l.Date, l.Duration, l.CaloriesBurned 
                                                  FROM Workout_Log l 
                                                  JOIN Workout w ON l.WorkoutID = w.WorkoutID 
                                                  WHERE l.UserID = ? 
                                                  ORDER BY l.Date DESC");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $history_result = $stmt->get_result();

                            if ($history_result->num_rows > 0) {
                                while ($row = $history_result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . date('M d, Y', strtotime($row['Date'])) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
                                    echo "<td>" . $row['Duration'] . " mins</td>";
                                    echo "<td>" . round($row['CaloriesBurned']) . " kcal</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align: center; color: var(--text-muted);'>No workouts logged yet</td></tr>";
                            }
                            $stmt->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="js/script.js"></script>
</body>

</html>