<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['UserID'];

// Auto-shifting weekly chart: Calculate current week boundaries
// Week = 7 days centered around today (3 days before, today, 3 days after)
$dates = [];
$calories = [];
$expenses = [];

// Calculate week range: 3 days before today to 3 days after today = 7 days total
for ($i = 3; $i >= -3; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    
    // Format as clean absolute date: "Jan 1", "Jan 2", etc.
    $dates[] = date('M j', strtotime($d));
    
    $q = $conn->query("SELECT SUM(Total_calorie) as c, SUM(Total_cost) as m FROM Meal_log WHERE UserID = $user_id AND Date = '$d'");
    $r = $q->fetch_assoc();
    $calories[] = $r['c'] ?? 0;
    $expenses[] = $r['m'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - FitLife Pro</title>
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
                    <h1>Detailed Analytics</h1>
                    <p>Track your long-term calorie and budget performance.</p>
                </div>
            </header>

            <div style="background: white; padding: 1.25rem; border-radius: 12px; box-shadow: var(--shadow-sm); margin-bottom: 2rem; max-width: 700px;">
                <h3 style="font-size: 1rem; margin-bottom: 1rem;">Calories vs Cost This Week</h3>
                <div style="height: 120px; position: relative;">
                    <canvas id="detailedChart"></canvas>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">Avg. Daily Calories</div>
                    <div class="stat-value"><?php echo count($calories) > 0 ? round(array_sum($calories) / count($calories)) : 0; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">Avg. Daily Cost</div>
                    <div class="stat-value"><?php echo count($expenses) > 0 ? round(array_sum($expenses) / count($expenses), 2) : 0; ?> BDT</div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const ctx = document.getElementById('detailedChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [
                    {
                        label: 'Calories (kcal)',
                        data: <?php echo json_encode($calories); ?>,
                        backgroundColor: 'rgba(99, 102, 241, 0.8)',
                        borderRadius: 5,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Cost (BDT)',
                        data: <?php echo json_encode($expenses); ?>,
                        backgroundColor: 'rgba(236, 72, 153, 0.8)',
                        borderRadius: 5,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        title: { display: true, text: 'Calories' }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        title: { display: true, text: 'Cost (BDT)' },
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    </script>
</body>
</html>
