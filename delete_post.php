<?php
require 'db.php';
require 'header.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
$is_moderator = !empty($_SESSION['is_moderator']);

if ($post_id <= 0) {
    echo '<div class="card"><p class="error">Invalid post ID.</p></div>';
    require 'footer.php';
    exit;
}

// verify who owns the post
$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    echo '<div class="card"><p class="error">Post not found.</p></div>';
    require 'footer.php';
    exit;
}

// OP or mod may remove
if ($post['user_id'] != $_SESSION['user_id'] && !$is_moderator) {
    echo '<div class="card"><p class="error">You do not have permission to delete this post.</p></div>';
    require 'footer.php';
    exit;
}

// delete the post 
$stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
$stmt->execute([$post_id]);

header('Location: index.php');
exit;
