<?php
session_start();
if (isset($_SESSION['UserID'])) {
    if ($_SESSION['Email'] === 'admin123@gmail.com') {
        header("Location: admin/admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <!-- Project Portal #ggg --> FitLife Pro</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-card fade-in">
            <div class="auth-header">
                <div class="logo">
                    <i class="fas fa-heartbeat fa-3x" style="color: var(--primary-color);"></i>
                </div>
                <h2>Welcome Back</h2>
                <p>Enter your credentials to access your portal</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Sign In <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i>
                </button>

                <div style="margin-top: 1.5rem; text-align: center; font-size: 0.875rem;">
                    <p style="color: var(--text-muted);">Don't have an account? <a href="register.php"
                            style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Register
                            Here</a></p>
                </div>

            </form>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>

</html>