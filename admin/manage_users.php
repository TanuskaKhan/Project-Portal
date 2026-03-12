<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['UserID']) || $_SESSION['Email'] !== 'admin123@gmail.com') {
    header("Location: ../index.php");
    exit();
}

$users = $conn->query("SELECT * FROM USER WHERE Email != 'admin123@gmail.com'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Project Portal</title>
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
                    <a href="manage_users.php" class="nav-link active">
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
                    <h1>Manage Users</h1>
                    <p>View and manage registered users.</p>
                </div>
            </header>

            <div class="table-container">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Height (cm)</th>
                                <th>Weight (kg)</th>
                                <th>Activity Level</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($users->num_rows > 0): ?>
                                <?php while($row = $users->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $row['UserID']; ?></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                <div style="width: 32px; height: 32px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem;">
                                                    <?php echo substr($row['Name'], 0, 1); ?>
                                                </div>
                                                <?php echo htmlspecialchars($row['Name']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['Email']); ?></td>
                                        <td><?php echo $row['Height']; ?></td>
                                        <td><?php echo $row['Weight']; ?></td>
                                        <td>
                                            <span style="padding: 0.25rem 0.5rem; background: #dbeafe; color: #1e40af; border-radius: 4px; font-size: 0.75rem;">
                                                <?php echo htmlspecialchars($row['ActivityLevel']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; width: auto;">
                                                Details
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" style="text-align: center;">No users found</td></tr>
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
