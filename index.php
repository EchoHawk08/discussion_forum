<?php
require 'db.php';
require 'header.php';

require_login();

// fetch posts
$stmt = $pdo->query('
    SELECT posts.id, posts.title, posts.body, posts.created_at, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.created_at DESC
');
$posts = $stmt->fetchAll();
?>

<div class="card">
    <h2>Discussion Topics</h2>
    <p><a href="new_post.php" class="btn">Create New Post</a></p>
</div>

<?php if (!$posts): ?>
    <div class="card">
        <p>No posts yet. You could be the first! <a href="new_post.php">create a post</a>!</p>
    </div>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="card">
            <h3>
                <a href="post.php?id=<?php echo $post['id']; ?>">
                    <?php echo htmlspecialchars($post['title']); ?>
                </a>
            </h3>
            <p class="meta">
                Created by <?php echo htmlspecialchars($post['username']); ?>
                at <?php echo format_date($post['created_at']); ?>
            </p>
            <p>
                <?php
                $preview = mb_substr($post['body'], 0, 150);
                echo nl2br(htmlspecialchars($preview));
                if (mb_strlen($post['body']) > 150) echo '...';
                ?>
            </p>
            <p>

            
            </p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require 'footer.php'; ?>
