<?php
require 'db.php';
require 'header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// http://localhost/discussion_forum/login.php

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // require fields to be filled
    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // safety, needs work
        if (!$user) {
            $error = 'Invalid username or password.';
        } else {
            if ($user['lock_until'] && strtotime($user['lock_until']) > time()) {
                $remaining = strtotime($user['lock_until']) - time();
                $minutes = ceil($remaining / 60);
                $error = "Account locked, try again in {$minutes} minute(s).";
            } else {
                if (password_verify($password, $user['password_hash'])) {

                    $stmt = $pdo->prepare('UPDATE users SET failed_attempts = 0, lock_until = NULL WHERE id = ?');
                    $stmt->execute([$user['id']]);

                    
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['is_moderator'] = !empty($user['is_moderator']);

                    header('Location: index.php');
                    exit;
                } else {
                    // increment failed attempts
                    $failed = (int)$user['failed_attempts'] + 1;

                    if ($failed >= 5) {
                        // lock, needs work
                        $lockUntil = date('Y-m-d H:i:s', time() + 15 * 60);
                        $stmt = $pdo->prepare('UPDATE users SET failed_attempts = ?, lock_until = ? WHERE id = ?');
                        $stmt->execute([$failed, $lockUntil, $user['id']]);
                        $error = 'Too many failed attempts. Try again in 15 minutes.';
                    } else {
                        $stmt = $pdo->prepare('UPDATE users SET failed_attempts = ? WHERE id = ?');
                        $stmt->execute([$failed, $user['id']]);
                        $error = 'Invalid username or password.';
                    }
                }
            }
        }
    }
}
?>

<div class="card">
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Login</button>
    </form>

    <p>Don’t have an account? <a href="register.php">Register here</a>.</p>
</div>

<?php require 'footer.php'; ?>
