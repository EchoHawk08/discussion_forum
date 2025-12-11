<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        header('Location: register.php');
        exit;
    }
}

function format_date($mysqlDate) { 
    return date("g:ia m/d/Y", strtotime($mysqlDate)); 
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forum Lite</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <div>
        <strong>Forum Lite</strong>
    </div>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            <?php if (!empty($_SESSION['is_moderator'])): ?>
                <span class="meta">(Moderator)</span>
            <?php endif; ?>
            <a class="nav-btn" href="index.php">Home</a>
            <a class="nav-btn" href="profile.php">Profile</a>
            <a class="nav-btn" href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            &nbsp;|&nbsp;
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</header>
<main>
