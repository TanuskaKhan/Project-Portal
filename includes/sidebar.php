<nav class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-heartbeat"></i> 
        <!-- Project Portal #ggg -->
        FitLife Pro
    </div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Overview
            </a>
        </li>
        <li class="nav-item">
            <a href="log_meal.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'log_meal.php' ? 'active' : ''; ?>">
                <i class="fas fa-utensils"></i> Log Meal
            </a>
        </li>
        <li class="nav-item">
            <a href="log_workout.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'log_workout.php' ? 'active' : ''; ?>">
                <i class="fas fa-dumbbell"></i> Log Workout
            </a>
        </li>
        <li class="nav-item">
            <a href="goals.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'goals.php' ? 'active' : ''; ?>">
                <i class="fas fa-bullseye"></i> Set Goal
            </a>
        </li>
        <li class="nav-item">
            <a href="substitutions.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'substitutions.php' ? 'active' : ''; ?>">
                <i class="fas fa-exchange-alt"></i> Substitutions
            </a>
        </li>
        <li class="nav-item">
            <a href="meals.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'meals.php' ? 'active' : ''; ?>">
                <i class="fas fa-hamburger"></i> Meal DB
            </a>
        </li>
        <li class="nav-item">
            <a href="suggest_meal.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'suggest_meal.php' ? 'active' : ''; ?>">
                <i class="fas fa-robot"></i> AI Chef
            </a>
        </li>
        <li class="nav-item">
            <a href="analytics.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> Analytics
            </a>
        </li>
        <li class="nav-item">
            <a href="profile.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-edit"></i> Profile
            </a>
        </li>
    </ul>
    <a href="logout.php" class="nav-link logout-link">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</nav>
