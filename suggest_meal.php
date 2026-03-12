<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['UserID'];
$budget = isset($_GET['budget']) ? (float)$_GET['budget'] : 0;

// 1. Calculate BMR & TDEE (Total Daily Energy Expenditure)
$stmt = $conn->prepare("SELECT Weight, Height, Age, Gender, ActivityLevel FROM USER WHERE UserID = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$bmr = 0;
if ($user && $user['Weight'] > 0) {
    if ($user['Gender'] === 'Male') {
        $bmr = (10 * $user['Weight']) + (6.25 * $user['Height']) - (5 * $user['Age']) + 5;
    } else {
        $bmr = (10 * $user['Weight']) + (6.25 * $user['Height']) - (5 * $user['Age']) - 161;
    }
}

// Activity Multiplier
$multipliers = ['Sedentary' => 1.2, 'Moderate' => 1.55, 'Active' => 1.9];
$tdee = $bmr * ($multipliers[$user['ActivityLevel']] ?? 1.2);

// 2. Fetch Consumed Calories Today
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT SUM(Total_calorie) as today_cals FROM Meal_log WHERE UserID = ? AND Date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$consumed_cals = $stmt->get_result()->fetch_assoc()['today_cals'] ?? 0;
$stmt->close();

$remaining_cals = max(0, $tdee - $consumed_cals);

// 3. AI Recommendation Logic
$recommendations = [];
if ($budget > 0) {
    // Basic AI: Find meals that fit budget AND fit within remaining calories (with some buffer)
    $sql = "SELECT * FROM Dish WHERE EstCost <= ? AND EstCalories <= ? ORDER BY EstCalories DESC LIMIT 3";
    $stmt = $conn->prepare($sql);
    $calorie_limit = $remaining_cals + 200; // Allow slight overage
    $stmt->bind_param("dd", $budget, $calorie_limit);
    $stmt->execute();
    $recommendations = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Meal Suggestions - <!-- Project Portal #ggg --> FitLife Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .search-btn-small {
            padding: 0.5rem 1rem !important; /* Smaller padding */
            font-size: 0.9rem !important;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content fade-in">
            <header class="header">
                <div class="welcome-text">
                    <h1>AI Meal Advisor</h1>
                    <p>Smart choices based on your budget & goals.</p>
                </div>
            </header>

            <!-- Status Bar -->
            <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); margin-bottom: 2rem;">
                <div class="stat-card">
                    <div class="stat-header">Daily Goal (TDEE)</div>
                    <div class="stat-value"><?php echo round($tdee); ?> kcal</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">Remaining Calories</div>
                    <div class="stat-value" style="color: var(--primary-color);">
                        <?php echo round($remaining_cals); ?> kcal
                    </div>
                </div>
            </div>

            <!-- Input Section -->
            <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow); margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem;">Tell us your budget</h3>
                <form action="suggest_meal.php" method="GET" style="display: flex; gap: 10px; align-items: flex-end;">
                    <div style="flex-grow: 1;">
                        <label class="form-label">Available Budget for Meal (BDT)</label>
                        <input type="number" name="budget" class="form-control" placeholder="e.g. 150" value="<?php echo $budget > 0 ? $budget : ''; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary search-btn-small">
                        <i class="fas fa-magic"></i> Suggest Details
                    </button>
                </form>
            </div>

            <!-- Results -->
            <?php if ($budget > 0): ?>
                <h3>Recommended for You</h3>
                <?php if ($recommendations && $recommendations->num_rows > 0): ?>
                    <div class="stats-grid">
                        <?php while($row = $recommendations->fetch_assoc()): ?>
                            <div class="stat-card" style="border-left: 5px solid #10b981;">
                                <div class="stat-header" style="font-size: 1.2rem; color: #333; margin-bottom: 0.5rem;">
                                    <?php echo htmlspecialchars($row['Name']); ?>
                                </div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                    <span style="font-weight: bold; color: var(--primary-color);"><?php echo $row['EstCalories']; ?> kcal</span>
                                    <span style="font-weight: bold; color: #10b981;"><?php echo $row['EstCost']; ?> BDT</span>
                                </div>
                                <div style="font-size: 0.9rem; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($row['Description']); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; color: var(--text-muted); padding: 2rem;">
                        <i class="fas fa-frown fa-2x"></i><br><br>
                        No meals found within this budget that fit your calorie needs.<br>Try increasing your budget or checking specific substitutions.
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        </main>
    </div>
</body>
</html>
