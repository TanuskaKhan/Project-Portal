<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

$search = "";
$sql = "SELECT * FROM Dish";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $sql .= " WHERE Name LIKE '%$search%' OR Description LIKE '%$search%'";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Database - <!-- Project Portal #ggg --> FitLife Pro</title>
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
                    <h1>Bangladeshi Meal Database</h1>
                    <p>Curated list of local dishes.</p>
                </div>
            </header>

            <div class="search-box" style="margin-bottom: 2rem;">
                <form action="meals.php" method="GET" style="display: flex; gap: 10px;">
                    <input type="text" name="search" class="form-control" placeholder="Search dish..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>

            <div class="stats-grid">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="stat-card" style="display: block;">
                            <div class="stat-header" style="font-size: 1.1rem; color: var(--primary-color); padding-bottom: 0.5rem; margin-bottom: 0.5rem; border-bottom: 1px solid var(--border-color);">
                                <?php echo htmlspecialchars($row['Name']); ?>
                            </div>
                            <div style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1rem;">
                                <?php echo htmlspecialchars($row['Description']); ?>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.85rem;">
                                <span><i class="fas fa-globe-asia"></i> <?php echo htmlspecialchars($row['CuisineType']); ?></span>
                                <!-- Placeholder values as detailed nutrition is not yet in DB table structure, but requested in feature -->
                                <span><i class="fas fa-dollar-sign"></i> Est. 50-150 BDT</span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No meals found.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
