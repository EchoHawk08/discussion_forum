<?php
require 'db.php';
require 'header.php';

require_login();

// fetch currently loggged user info
$stmt = $pdo->prepare('SELECT username, email, created_at, is_moderator FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    echo '<div class="card"><p class="error">User not found.</p></div>';
    require 'footer.php';
    exit;
}

// fetch posts
$stmtPosts = $pdo->prepare('
    SELECT id, title, created_at
    FROM posts
    WHERE user_id = ?
    ORDER BY created_at DESC
');
$stmtPosts->execute([$_SESSION['user_id']]);
$userPosts = $stmtPosts->fetchAll();

// fetch replies
$stmtReplies = $pdo->prepare('
    SELECT replies.id, replies.post_id, replies.body, replies.created_at, posts.title AS post_title
    FROM replies
    JOIN posts ON replies.post_id = posts.id
    WHERE replies.user_id = ?
    ORDER BY replies.created_at DESC
');
$stmtReplies->execute([$_SESSION['user_id']]);
$userReplies = $stmtReplies->fetchAll();
?>

<div class="card">
    <h2>My Profile</h2>

    <?php if ($user): ?>
        <p>
            <strong>Username:</strong>
            <?php echo htmlspecialchars($user['username']); ?>
            <?php if (!empty($user['is_moderator'])): ?>
                <span class="meta">(Moderator)</span>
            <?php endif; ?>
        </p>

        <p><strong>Email:</strong>
            <?php echo $user['email'] ? htmlspecialchars($user['email']) : '<em>Not set</em>'; ?>
        </p>

        <p><strong>Member since:</strong> <?php echo format_date($user['created_at']); ?></p>

        <p>
            <a href="password_reset.php" class="btn">Change Password</a>
        </p>
    <?php else: ?>
        <p class="error">User not found.</p>
    <?php endif; ?>
</div>

<div class="card">
    <h3>My Posts</h3>

    <?php if (!$userPosts): ?>
        <p>You don't have any posts yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($userPosts as $postRow): ?>
                <li>
                    <a href="post.php?id=<?php echo $postRow['id']; ?>">
                        <?php echo htmlspecialchars($postRow['title']); ?>
                    </a>
                    <span class="meta">
                        (<?php echo format_date($postRow['created_at']); ?>)
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<div class="card">
    <h3>My Replies</h3>

    <?php if (!$userReplies): ?>
        <p>You dont have any replies yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($userReplies as $reply): ?>
                <li>
                    On
                    <a href="post.php?id=<?php echo $reply['post_id']; ?>">
                        <?php echo htmlspecialchars($reply['post_title']); ?>
                    </a>
                    <span class="meta">
                        (<?php echo format_date($reply['created_at']); ?>)
                    </span>
                    <br>
                    <span class="meta">
                        "<?php
                            // preview reply
                            $preview = mb_substr($reply['body'], 0, 120);
                            echo nl2br(htmlspecialchars($preview));
                            if (mb_strlen($reply['body']) > 120) echo '...';
                        ?>"
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
