<?php
require 'db.php';
require 'header.php';

require_login();

$reply_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($reply_id <= 0) {
    echo '<div class="card"><p class="error">Bad reply ID.</p></div>';
    require 'footer.php';
    exit;
}

// fetch reply
$stmt = $pdo->prepare('SELECT * FROM replies WHERE id = ?');
$stmt->execute([$reply_id]);
$reply = $stmt->fetch();

if (!$reply) {
    echo '<div class="card"><p class="error">Reply not found or doesnt exist.</p></div>';
    require 'footer.php';
    exit;
}

// only OP can edit and not mod
if ($reply['user_id'] != $_SESSION['user_id']) {
    echo '<div class="card"><p class="error">You do not have permission to edit this reply.</p></div>';
    require 'footer.php';
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = trim($_POST['body'] ?? '');

    if ($body === '') {
        $error = 'Reply cannot be empty.';
    } else {
        $stmt = $pdo->prepare('UPDATE replies SET body = ? WHERE id = ?');
        $stmt->execute([$body, $reply_id]);

        // Redirect back to the main post page
        header('Location: post.php?id=' . $reply['post_id']);
        exit;
    }
}
?>

<div class="card">
    <h2>Edit Reply</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="edit_reply.php?id=<?php echo $reply_id; ?>">
        <label>Reply</label>
        <textarea name="body" required><?php echo htmlspecialchars($reply['body']); ?></textarea>

        <button type="submit" class="btn">Save Changes</button>
        <a href="post.php?id=<?php echo $reply['post_id']; ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require 'footer.php'; ?>
