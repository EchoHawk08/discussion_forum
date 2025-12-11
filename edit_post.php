<?php
require 'db.php';
require 'header.php';

require_login();

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($post_id <= 0) {
    echo '<div class="card"><p class="error">Bad post ID.</p></div>';
    require 'footer.php';
    exit;
}

// fetch post
$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    echo '<div class="card"><p class="error">Post not found or doesnt exist.</p></div>';
    require 'footer.php';
    exit;
}

// only OP can edit and not mod
if ($post['user_id'] != $_SESSION['user_id']) {
    echo '<div class="card"><p class="error">You do not have permission to edit this post.</p></div>';
    require 'footer.php';
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');

    // require fields to be filled
    if ($title === '' || $body === '') {
        $error = 'Both title and body are required.';
    } else {
        $stmt = $pdo->prepare('UPDATE posts SET title = ?, body = ? WHERE id = ?');
        $stmt->execute([$title, $body, $post_id]);


        header('Location: post.php?id=' . $post_id);
        exit;
    }
}
?>

<div class="card">
    <h2>Edit Post</h2>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="edit_post.php?id=<?php echo $post_id; ?>">
        <label>Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>

        <label>Body</label>
        <textarea name="body" required><?php echo htmlspecialchars($post['body']); ?></textarea>

        <button type="submit" class="btn">Save Changes</button>
        <a href="post.php?id=<?php echo $post_id; ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require 'footer.php'; ?>
