<?php
require 'db.php';
require 'header.php';

require_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');

    // require fields to be filled
    if ($title === '' || $body === '') {
        $error = 'Both title and body are required.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO posts (user_id, title, body) VALUES (?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $title, $body]);
        $newId = $pdo->lastInsertId();
        header('Location: post.php?id=' . $newId);
        exit;
    }
}
?>

<div class="card">
    <h2>Create New Post</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="new_post.php">
        <label>Title</label>
        <input type="text" name="title" required>

        <label>Body</label>
        <textarea name="body" required></textarea>

        <button type="submit" class="btn">Post</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require 'footer.php'; ?>
