<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

// Get user data
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard - Voyega.lk</title>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
</head>
<body>
    <div class="hero">
        <nav>
            <img src="IMG_5904.PNG" alt="Voyega Logo" class="logo">
            <ul>
                <li><a href="index.html" class="nav-link">Home</a></li>
                <li><a href="collections.html" class="nav-link">Collections</a></li>
                <li><a href="privacy.html" class="nav-link">Privacy</a></li>
                <li><a href="contact.html" class="nav-link">Contact</a></li>
                <li><a href="cart.html" class="nav-link cart-nav-link"><ion-icon name="cart-outline"></ion-icon> <span class="cart-badge" style="display:none;">0</span></a></li>
            </ul>
            <div class="nav-button">
                <a href="profile.php" class="login-btn">Profile</a>
                <a href="logout.php" class="join-btn">Logout</a>
                <button class="theme-toggle">
                    <ion-icon name="moon-outline"></ion-icon>
                </button>
            </div>
        </nav>

        <div class="dashboard-container anim">
            <h1 class="welcome-header">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h1>
            <p>You are now logged in to your account.</p>
            <br>
            <a href="profile.php" class="dashboard-btn">My Profile</a>
            <a href="collections.html" class="dashboard-btn">Shop Now</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        
        <img src="pic.png" alt="Shopping Feature" class="feature-img anim" style="opacity:0.3; z-index:1;">
    </div>
    
    <script src="script.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
