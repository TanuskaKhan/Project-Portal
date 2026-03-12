<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['UserID']) || $_SESSION['Email'] !== 'admin123@gmail.com') {
    header("Location: ../index.php");
    exit();
}

// Fetch all meals with user info
$meals = $conn->query("
    SELECT m.Log_id, m.Date, m.Meal_type, m.Total_calorie, u.Name 
    FROM Meal_log m 
    JOIN USER u ON m.UserID = u.UserID 
    ORDER BY m.Date DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Records - Project Portal</title>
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
                    <a href="admin_dashboard.php" class="nav-link">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_users.php" class="nav-link">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_records.php" class="nav-link active">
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
                    <h1>System Records</h1>
                    <p>All meal logs in the system.</p>
                </div>
            </header>

            <div class="table-container">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Log ID</th>
                                <th>User</th>
                                <th>Date</th>
                                <th>Meal Type</th>
                                <th>Calories</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($meals->num_rows > 0): ?>
                                <?php while ($row = $meals->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $row['Log_id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['Name']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($row['Date'])); ?></td>
                                        <td>
                                            <span
                                                style="padding: 0.25rem 0.5rem; background: #f3f4f6; border-radius: 4px; font-size: 0.75rem;">
                                                <?php echo htmlspecialchars($row['Meal_type']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $row['Total_calorie']; ?> kcal</td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">No logs found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="../js/script.js"></script>
</body>

</html>