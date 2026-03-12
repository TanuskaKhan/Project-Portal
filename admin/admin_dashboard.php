<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['UserID']) || $_SESSION['Email'] !== 'admin123@gmail.com') {
    header("Location: ../index.php");
    exit();
}

$admin_name = $_SESSION['Name'];

// Count Users
$user_count = $conn->query("SELECT count(*) as count FROM USER WHERE Email != 'admin123@gmail.com'")->fetch_assoc()['count'];
$male_count = $conn->query("SELECT count(*) as count FROM USER WHERE Gender = 'Male' AND Email != 'admin123@gmail.com'")->fetch_assoc()['count'];
$female_count = $conn->query("SELECT count(*) as count FROM USER WHERE Gender = 'Female' AND Email != 'admin123@gmail.com'")->fetch_assoc()['count'];

// Count Total Meals Logged
$meal_count = $conn->query("SELECT count(*) as count FROM Meal_log")->fetch_assoc()['count'];

// Count Total Workouts Logged
$workout_count = $conn->query("SELECT count(*) as count FROM Workout_Log")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Project Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-shield-alt"></i> Admin Panel
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="admin_dashboard.php" class="nav-link active">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_users.php" class="nav-link">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_records.php" class="nav-link">
                        <i class="fas fa-database"></i> System Records
                    </a>
                </li>
            </ul>
            <a href="admin_logout.php" class="nav-link logout-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content fade-in">
            <header class="header">
                <div class="welcome-text">
                    <h1>Administrator Dashboard</h1>
                    <p>System Overview & Statistics</p>
                </div>
            </header>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">Total Users</div>
                    <div class="stat-value">
                        <?php echo $user_count; ?>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-user-plus"></i> Registered members
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">Male Users</div>
                    <div class="stat-value">
                        <?php echo $male_count; ?>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-mars"></i> Registered
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">Female Users</div>
                    <div class="stat-value">
                        <?php echo $female_count; ?>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-venus"></i> Registered
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">Total Meals Logged</div>
                    <div class="stat-value">
                        <?php echo $meal_count; ?>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-utensils"></i> Across the system
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">Workouts Logged</div>
                    <div class="stat-value">
                        <?php echo $workout_count; ?>
                    </div>
                    <div class="stat-trend">
                        <i class="fas fa-running"></i> Total sessions
                    </div>
                </div>
            </div>

            <!-- Recent Registrations (Example) -->
            <div class="table-container">
                <div class="table-header">
                    <h3>Recent User Registrations</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Gender</th>
                                <th>Activity Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->prepare("SELECT Name, Email, Gender, ActivityLevel FROM USER WHERE Email != 'admin123@gmail.com' ORDER BY UserID DESC LIMIT 5");
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['Gender']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['ActivityLevel']) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align: center; color: var(--text-muted);'>No users found</td></tr>";
                            }
                            $stmt->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
    <script src="../js/script.js"></script>
</body>

</html>