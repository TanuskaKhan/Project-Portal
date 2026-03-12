<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['UserID'];
$success_msg = "";
$error_msg = "";

// 1. Fetch current user data
$stmt = $conn->prepare("SELECT * FROM USER WHERE UserID = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_info = $stmt->get_result()->fetch_assoc();
$stmt->close();

// 2. Handle Weight Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_weight'])) {
    $new_weight = (float)$_POST['weight'];
    $date = date('Y-m-d');

    // Update USER table
    $stmt = $conn->prepare("UPDATE USER SET Weight = ? WHERE UserID = ?");
    $stmt->bind_param("di", $new_weight, $user_id);
    
    if ($stmt->execute()) {
        // Log to Weight_History
        // Use REPLACE or CHECK to avoid duplicate logs for same day
        $check = $conn->prepare("SELECT HistoryID FROM Weight_History WHERE UserID = ? AND Date = ?");
        $check->bind_param("is", $user_id, $date);
        $check->execute();
        $res = $check->get_result();
        
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $hid = $row['HistoryID'];
            $upd = $conn->prepare("UPDATE Weight_History SET Weight = ? WHERE HistoryID = ?");
            $upd->bind_param("di", $new_weight, $hid);
            $upd->execute();
            $upd->close();
        } else {
            $ins = $conn->prepare("INSERT INTO Weight_History (UserID, Weight, Date) VALUES (?, ?, ?)");
            $ins->bind_param("id s", $user_id, $new_weight, $date);
            $ins->execute();
            $ins->close();
        }
        $check->close();
        $success_msg = "Weight updated successfully!";
        // Refresh info
        $user_info['Weight'] = $new_weight;
    } else {
        $error_msg = "Failed to update weight.";
    }
    $stmt->close();
}

// 3. Fetch Weight History for history chart
$history = $conn->query("SELECT Date, Weight FROM Weight_History WHERE UserID = $user_id ORDER BY Date ASC LIMIT 30");
$history_dates = [];
$history_weights = [];
while ($row = $history->fetch_assoc()) {
    $history_dates[] = date('M d', strtotime($row['Date']));
    $history_weights[] = $row['Weight'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - FitLife Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content fade-in">
            <header class="header">
                <div class="welcome-text">
                    <h1>Your Profile</h1>
                    <p>Manage your health data.</p>
                </div>
            </header>

            <?php if ($success_msg): ?>
                <div class="alert" style="background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <div class="stats-grid" style="grid-template-columns: 1fr 2fr;">
                <!-- Update Weight Form -->
                <div class="stat-card">
                    <h3 style="margin-bottom: 1.5rem;">Update Today's Weight</h3>
                    <form action="profile.php" method="POST">
                        <div class="form-group">
                            <label class="form-label">Current Weight (kg)</label>
                            <input type="number" step="0.1" name="weight" class="form-control" value="<?php echo $user_info['Weight']; ?>" required>
                        </div>
                        <button type="submit" name="update_weight" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-balance-scale"></i> Update Weight
                        </button>
                    </form>
                </div>

                <!-- Weight Progress Chart -->
                <div class="stat-card">
                    <h3 style="margin-bottom: 1.5rem;">Weight Progress</h3>
                    <canvas id="weightChart" style="max-height: 300px;"></canvas>
                </div>
            </div>

            <div class="table-container" style="margin-top: 2rem;">
                <div class="table-header">
                    <h3>Personal Details</h3>
                </div>
                <div style="padding: 1.5rem;">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($user_info['Name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user_info['Email']); ?></p>
                    <p><strong>Gender:</strong> <?php echo $user_info['Gender']; ?></p>
                    <p><strong>Height:</strong> <?php echo $user_info['Height']; ?> cm</p>
                    <p><strong>Activity Level:</strong> <?php echo $user_info['ActivityLevel']; ?></p>
                    <p><strong>Age:</strong> <?php echo $user_info['Age']; ?> years</p>
                </div>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('weightChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($history_dates); ?>,
                datasets: [{
                    label: 'Weight (kg)',
                    data: <?php echo json_encode($history_weights); ?>,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#6366f1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: false,
                        grid: { borderDash: [5, 5] }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>
