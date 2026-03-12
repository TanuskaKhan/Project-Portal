<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID']) || $_SESSION['Email'] === 'admin123@gmail.com') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['UserID'];
$name = $_SESSION['Name'];

// Fetch User Stats
$stmt = $conn->prepare("SELECT Weight, Height, ActivityLevel, Gender, Age FROM USER WHERE UserID = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_info = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch Goal
$stmt = $conn->prepare("SELECT Target_Weight, End_Date FROM Goal WHERE UserID = ? ORDER BY Goal_id DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$goal_info = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Calculate BMI & BMR
$bmi = 0;
$bmr = 0;
if ($user_info['Height'] > 0) {
    // BMI
    $height_m = $user_info['Height'] / 100;
    $bmi = round($user_info['Weight'] / ($height_m * $height_m), 1);

    // BMR (Mifflin-St Jeor Equation)
    // Men: (10 × weight in kg) + (6.25 × height in cm) - (5 × age in years) + 5
    // Women: (10 × weight in kg) + (6.25 × height in cm) - (5 × age in years) - 161
    $age = $user_info['Age'] ?? 25; // Default to 25 if not set
    $weight = $user_info['Weight'];
    $height = $user_info['Height'];

    if ($user_info['Gender'] === 'Male') {
        $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) + 5;
    } else {
        $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age) - 161;
    }
}

// Fetch Today's Calories
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT SUM(Total_calorie) as today_cals FROM Meal_log WHERE UserID = ? AND Date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$cal_result = $stmt->get_result()->fetch_assoc();
$today_cals = $cal_result['today_cals'] ?? 0;
$stmt->close();

// Fetch Today's Workouts
$stmt = $conn->prepare("SELECT SUM(CaloriesBurned) as burnt FROM Workout_Log WHERE UserID = ? AND Date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$work_result = $stmt->get_result()->fetch_assoc();
$today_burnt = $work_result['burnt'] ?? 0;
$stmt->close();

// Deficit Calculation
// Net Calories = Sc (Consumed) - (BMR + Sb (Burned))
// If Net < 0, Deficit (Good for weight loss). If Net > 0, Surplus.
// Alternatively: Remaining = (TDEE + Burnt) - Consumed
// Let's show "Deficit" as (TDEE + Burnt) - Consumed. Positive = Deficit. Negative = Surplus.
// Activity multiplier is already in TDEE, but Workout_Log adds specific exercises.
// To avoid double counting, usually TDEE includes 'activity level'.
// But for this feature request "total calorie burnt throughout the day", we will simply display $today_burnt separately.
// And "Deficit" = (BMR * ActivityFactor + ExtraWorkout) - Consumed.
// Let's use the TDEE calculated earlier.

$daily_need = $bmr * 1.2; // Base TDEE (Sedentary) to be safe, plus logged workouts?
// Or just use the User's Activity Level TDEE.
$multipliers = ['Sedentary' => 1.2, 'Moderate' => 1.55, 'Active' => 1.9];
$tdee = $bmr * ($multipliers[$user_info['ActivityLevel'] ?? 'Sedentary'] ?? 1.2);
$total_energy_out = $tdee + $today_burnt;
$net_status = $total_energy_out - $today_cals;
$status_text = $net_status >= 0 ? "Deficit (On Track)" : "Surplus (Over Limit)";
$status_color = $net_status >= 0 ? "#10b981" : "#ef4444";

// Fetch Weekly Analytics Data (Including Tomorrow for Meal Plans)
$dates = [];
$calories = [];
$expenses = [];

for ($i = 5; $i >= -1; $i--) { // From 5 days ago to 1 day ahead
    $d = date('Y-m-d', strtotime("-$i days"));
    $dates[] = ($i == -1) ? "Tomorrow" : (($i == 0) ? "Today" : date('M d', strtotime($d)));

    // Calories & Cost
    $q = $conn->query("SELECT SUM(Total_calorie) as c, SUM(Total_cost) as m FROM Meal_log WHERE UserID = $user_id AND Date = '$d'");
    $r = $q->fetch_assoc();
    $calories[] = $r['c'] ?? 0;
    $expenses[] = $r['m'] ?? 0;
}

?>

<!DOCTYPE html>
<html lang="en">
<!-- Project Portal #ggg -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FitLife Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container-small {
            height: 120px;
            /* Further reduced from 200px */
            position: relative;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content fade-in">
            <header class="header">
                <div class="welcome-text">
                    <h1>Welcome back,
                        <?php echo htmlspecialchars($name); ?>! 👋
                    </h1>
                    <p>Here's what's happening with your health today.</p>
                </div>
                <div class="user-profile">
                    <!-- Avatar placeholder or Initials -->
                    <div
                        style="width: 40px; height: 40px; background: var(--primary-color); border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        <?php echo substr($name, 0, 1); ?>
                    </div>
                </div>
            </header>

            <!-- Quick Actions -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 2rem;">
                <a href="log_meal.php" class="btn btn-primary" style="text-decoration: none; background: #8b5cf6;">
                    <i class="fas fa-utensils" style="margin-right: 0.5rem;"></i> Log Meal
                </a>
                <a href="log_workout.php" class="btn btn-primary" style="text-decoration: none; background: #ec4899;">
                    <i class="fas fa-dumbbell" style="margin-right: 0.5rem;"></i> Log Workout
                </a>
                <a href="goals.php" class="btn btn-primary" style="text-decoration: none; background: #10b981;">
                    <i class="fas fa-bullseye" style="margin-right: 0.5rem;"></i> Set Goal
                </a>
            </div>

            <!-- New Sidebar Links (Context: Sidebar logic is higher up, but this tool call is restricted to one file. Assuming sidebar is typically same file or included.) -->
            <!-- Wait, Sidebar is lines 59-88 in this file. I should update that separately or finding a way to inject here is awkward. I will just do the chart here. -->

            <!-- Analytics Chart -->
            <div
                style="background: white; padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: var(--shadow);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h3>Weekly Analytics</h3>
                    <a href="analytics.php"
                        style="font-size: 0.85rem; color: var(--primary-color); text-decoration: none;">View Full Chart
                        <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="chart-container-small">
                    <canvas id="analyticsChart"></canvas>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">Current Weight</div>
                    <div class="stat-value">
                        <?php echo $user_info['Weight']; ?> kg
                    </div>
                    <?php if ($goal_info): ?>
                        <div class="stat-trend">
                            Target:
                            <?php echo $goal_info['Target_Weight']; ?> kg
                        </div>
                    <?php endif; ?>
                </div>
                <div class="stat-card">
                    <div class="stat-header">BMI Score</div>
                    <div class="stat-value">
                        <?php echo $bmi; ?>
                    </div>
                    <div class="stat-trend">
                        <span style="color: <?php echo ($bmi >= 18.5 && $bmi <= 24.9) ? '#10b981' : '#f59e0b'; ?>">
                            <?php
                            if ($bmi < 18.5)
                                echo "Underweight";
                            elseif ($bmi <= 24.9)
                                echo "Healthy";
                            else
                                echo "Overweight";
                            ?>
                        </span>
                    </div>
                </div>
                <!-- BMR Card -->
                <div class="stat-card">
                    <div class="stat-header">BMR (Daily Need)</div>
                    <div class="stat-value"><?php echo round($bmr); ?></div>
                    <div class="stat-trend">kcal/day</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">Calories Today</div>
                    <div class="stat-value">
                        <?php echo $today_cals; ?>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-fire"></i> kcal
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">Burnt (Exercise)</div>
                    <div class="stat-value">
                        <?php echo round($today_burnt); ?>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-running"></i> kcal
                    </div>
                </div>
                <!-- Deficit Status -->
                <div class="stat-card" style="border-left: 5px solid <?php echo $status_color; ?>;">
                    <div class="stat-header">Net Status</div>
                    <div class="stat-value" style="font-size: 1.5rem; color: <?php echo $status_color; ?>;">
                        <?php echo round(abs($net_status)); ?> kcal
                    </div>
                    <div class="stat-trend" style="color: <?php echo $status_color; ?>;">
                        <?php echo $status_text; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="table-container" style="margin-bottom: 2rem;">
                <div class="table-header">
                    <h3>Recent Workouts</h3>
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
                            $stmt = $conn->prepare("SELECT w.Name, l.Date, l.Duration, l.CaloriesBurned FROM Workout_Log l JOIN Workout w ON l.WorkoutID = w.WorkoutID WHERE l.UserID = ? ORDER BY l.Date DESC LIMIT 3");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $w_result = $stmt->get_result();

                            if ($w_result->num_rows > 0) {
                                while ($row = $w_result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . date('M d', strtotime($row['Date'])) . "</td>";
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

            <!-- Recent Activity Table -->
            <div class="table-container">
                <div class="table-header">
                    <h3>Recent Meals</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Meal Type</th>
                                <th>Calories</th>
                                <th>Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->prepare("SELECT Date, Meal_type, Total_calorie, Total_cost FROM Meal_log WHERE UserID = ? ORDER BY Date DESC LIMIT 5");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . date('M d, Y', strtotime($row['Date'])) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Meal_type']) . "</td>";
                                    echo "<td>" . $row['Total_calorie'] . " kcal</td>";
                                    echo "<td>$" . number_format($row['Total_cost'], 2) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align: center; color: var(--text-muted);'>No meals logged yet</td></tr>";
                            }
                            $stmt->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('analyticsChart').getContext('2d');
        const analyticsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [
                    {
                        label: 'Calories (kcal)',
                        data: <?php echo json_encode($calories); ?>,
                        backgroundColor: '#8b5cf6',
                        yAxisID: 'y',
                    },
                    {
                        label: 'Cost (BDT)',
                        data: <?php echo json_encode($expenses); ?>,
                        backgroundColor: '#10b981',
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: { display: true, text: 'Calories' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: { display: true, text: 'Cost (BDT)' },
                        grid: {
                            drawOnChartArea: false,
                        },
                    },
                }
            }
        });
    </script>
    <script src="js/script.js"></script>
</body>

</html>