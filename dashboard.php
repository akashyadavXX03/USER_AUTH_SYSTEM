<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="logo">
            <img src="assets/logo.png" alt="Site Logo">
        </div>
        <nav>
            <ul>
                <li><a href="dashboard.php">Home</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="dashboard fade-in">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>Here are some useful options for you:</p>
        
        <div class="cards">
            <div class="card">
                <i class="fas fa-user-circle"></i>
                <h3>Profile</h3>
                <p>View and edit your profile details.</p>
                <a href="profile.php">Go to Profile</a>
            </div>
            <div class="card">
                <i class="fas fa-cogs"></i>
                <h3>Settings</h3>
                <p>Manage your account settings and preferences.</p>
                <a href="settings.php">Go to Settings</a>
            </div>
            <div class="card">
                <i class="fas fa-chart-line"></i>
                <h3>Reports</h3>
                <p>Check your activity reports and statistics.</p>
                <a href="#">View Reports</a>
            </div>
            <div class="card">
                <i class="fas fa-headset"></i>
                <h3>Support</h3>
                <p>Contact support for assistance or feedback.</p>
                <a href="#">Contact Support</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Your Company. Connect with us:</p>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
    </footer>
</body>
</html>
