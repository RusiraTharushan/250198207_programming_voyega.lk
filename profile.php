<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

require_once 'config.php';

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    $update_stmt = mysqli_prepare($conn, "UPDATE users SET phone = ?, address = ? WHERE id = ?");
    mysqli_stmt_bind_param($update_stmt, "ssi", $phone, $address, $_SESSION['user_id']);
    
    if (mysqli_stmt_execute($update_stmt)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Voyega.lk</title>
    <link rel="stylesheet" href="style.css">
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
                <a href="profile.php" class="login-btn active">Profile</a>
                <a href="logout.php" class="join-btn">Logout</a>
                <button class="theme-toggle">
                    <ion-icon name="moon-outline"></ion-icon>
                </button>
            </div>
        </nav>

        <div class="profile-container anim">
            <div style="text-align: center;">
                <div class="profile-avatar">
                    <ion-icon name="person-circle-outline"></ion-icon>
                </div>
            </div>
            <h1 class="profile-title">My Profile</h1>
            
            <form method="POST" action="">
                <div class="profile-field">
                    <label>Username</label>
                    <div class="readonly"><?php echo htmlspecialchars($user['username']); ?></div>
                </div>
                
                <div class="profile-field">
                    <label>Email Address</label>
                    <div class="readonly"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                
                <div class="profile-field">
                    <label>Member Since</label>
                    <div class="readonly"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></div>
                </div>
                
                <div class="profile-field">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Enter your phone number">
                </div>
                
                <div class="profile-field">
                    <label>Delivery Address</label>
                    <textarea name="address" rows="3" placeholder="Enter your full address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="btn">Save Changes</button>
            </form>
            
            <div class="profile-actions">
                <a href="dashboard.php" class="dashboard-btn">Back to Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
        
        <img src="pic.png" alt="Shopping Feature" class="feature-img anim" style="opacity:0.3; z-index:1;">
    </div>
    
    <script src="script.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
