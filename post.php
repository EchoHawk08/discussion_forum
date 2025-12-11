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

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['body'])) {
    $body = trim($_POST['body'] ?? '');
    // fields required
    if ($body === '') {
        $error = 'Reply is empty...';
    } else {
        $stmt = $pdo->prepare('INSERT INTO replies (post_id, user_id, body) VALUES (?, ?, ?)');
        $stmt->execute([$post_id, $_SESSION['user_id'], $body]);

        header('Location: post.php?id=' . $post_id);
        exit;
    }
}

// fetch posts
$stmt = $pdo->prepare('
    SELECT posts.*, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.id = ?
');
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    echo '<div class="card"><p class="error">Post not found.</p></div>';
    require 'footer.php';
    exit;
}

// fetch replies
$stmt = $pdo->prepare('
    SELECT replies.*, users.username
    FROM replies
    JOIN users ON replies.user_id = users.id
    WHERE replies.post_id = ?
    ORDER BY replies.created_at ASC
');
$stmt->execute([$post_id]);
$replies = $stmt->fetchAll();

// check for moderator
$is_moderator = !empty($_SESSION['is_moderator']);
?>

<div class="card">
    <h2><?php echo htmlspecialchars($post['title']); ?></h2>
    <p class="meta">
        Created by <?php echo htmlspecialchars($post['username']); ?>
        at <?php echo format_date($post['created_at']); ?>
    </p>
    <p><?php echo nl2br(htmlspecialchars($post['body'])); ?></p>

    <p>
        <a href="index.php">← Back to topics</a>
        <?php
            $is_owner = ($post['user_id'] == $_SESSION['user_id']);
            if ($is_owner):
        ?>
            &nbsp;|&nbsp;
            <a href="edit_post.php?id=<?php echo $post['id']; ?>">Edit post</a>
        <?php endif; ?>
        
        <?php if ($is_owner || $is_moderator): ?>
            &nbsp;|&nbsp;
            <a href="#"
               onclick="if (confirm('Are you sure you want to delete this post and all its replies?')) { document.getElementById('delete-post-<?php echo $post['id']; ?>').submit(); } return false;"
               class="link-button-danger">
                Delete
            </a>
            <form id="delete-post-<?php echo $post['id']; ?>"
                  method="post"
                  action="delete_post.php"
                  style="display:none;">
                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
            </form>
        <?php endif; ?>
    </p>
</div>

<div class="card">
    <h3>Replies</h3>

    <?php if (!$replies): ?>
        <p>No replies yet...</p>
    <?php else: ?>
        <?php foreach ($replies as $reply): ?>
            <div class="reply">
                <p class="meta">
                    <?php echo htmlspecialchars($reply['username']); ?>
                    on <?php echo format_date($reply['created_at']); ?>

                    <?php
                        $is_reply_owner = ($reply['user_id'] == $_SESSION['user_id']);
                        if ($is_reply_owner):
                    ?>
                        &nbsp;|&nbsp;
                        <a href="edit_reply.php?id=<?php echo $reply['id']; ?>">Edit reply</a>
                    <?php endif; ?>

                    <?php if ($is_reply_owner || $is_moderator): ?>
                        &nbsp;|&nbsp;
                        <a href="#"
                           onclick="if (confirm('Are you sure you want to delete this reply?')) { document.getElementById('delete-reply-<?php echo $reply['id']; ?>').submit(); } return false;"
                           class="link-button-danger">
                            Delete
                        </a>
                        <form id="delete-reply-<?php echo $reply['id']; ?>"
                              method="post"
                              action="delete_reply.php"
                              style="display:none;">
                            <input type="hidden" name="reply_id" value="<?php echo $reply['id']; ?>">
                        </form>
                    <?php endif; ?>
                </p>
                <p><?php echo nl2br(htmlspecialchars($reply['body'])); ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="card">
    <h3>Add a Reply</h3>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="post.php?id=<?php echo $post_id; ?>">
        <textarea name="body" required></textarea>
        <button type="submit" class="btn">Reply</button>
    </form>
</div>

<?php require 'footer.php'; ?>
