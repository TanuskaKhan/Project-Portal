<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: index.php");
    exit();
}

$results = [];
$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    // Redesigned query based on new schema
    $sql = "SELECT 
                i1.Name as Original, 
                i2.Name as Substitute, 
                s.CostSaving, 
                s.Note 
            FROM Substitution s
            JOIN Ingredient i1 ON s.OriginalIngredientID = i1.IngredientID
            JOIN Ingredient i2 ON s.SubstituteIngredientID = i2.IngredientID
            WHERE i1.Name LIKE ?";
            
    $stmt = $conn->prepare($sql);
    $param = "%$search%";
    $stmt->bind_param("s", $param);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Substitutions - <!-- Project Portal #ggg --> FitLife Pro</title>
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
                    <h1>Ingredient Substitutions</h1>
                    <p>Find cheaper, local alternatives.</p>
                </div>
            </header>

            <div class="search-box" style="margin-bottom: 2rem;">
                <form action="substitutions.php" method="GET" style="display: flex; gap: 10px;">
                    <input type="text" name="search" class="form-control" placeholder="Search ingredient (e.g. Olive Oil)..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>

            <?php if (!empty($results) && $results->num_rows > 0): ?>
                <div class="table-container">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Original</th>
                                    <th>Substitute</th>
                                    <th>Cost Saving (approx)</th>
                                    <th>Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $results->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['Original']); ?></td>
                                        <td style="color: var(--primary-color); font-weight: 600;"><?php echo htmlspecialchars($row['Substitute']); ?></td>
                                        <td><?php echo $row['CostSaving']; ?> BDT</td>
                                        <td><?php echo htmlspecialchars($row['Note']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php elseif (isset($_GET['search'])): ?>
                <div style="text-align: center; color: var(--text-muted);">No substitutions found for "<?php echo htmlspecialchars($search); ?>".</div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
