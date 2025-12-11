<?php
require 'db.php';
require 'header.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$reply_id = isset($_POST['reply_id']) ? (int)$_POST['reply_id'] : 0;
$is_moderator = !empty($_SESSION['is_moderator']);

if ($reply_id <= 0) {
    echo '<div class="card"><p class="error">Invalid reply ID.</p></div>';
    require 'footer.php';
    exit;
}

// fetch reply
$stmt = $pdo->prepare('SELECT * FROM replies WHERE id = ?');
$stmt->execute([$reply_id]);
$reply = $stmt->fetch();

if (!$reply) {
    echo '<div class="card"><p class="error">Reply not found.</p></div>';
    require 'footer.php';
    exit;
}

// OP or mod may remove
if ($reply['user_id'] != $_SESSION['user_id'] && !$is_moderator) {
    echo '<div class="card"><p class="error">You do not have permission to delete this reply.</p></div>';
    require 'footer.php';
    exit;
}

$post_id = $reply['post_id'];

// delete reply
$stmt = $pdo->prepare('DELETE FROM replies WHERE id = ?');
$stmt->execute([$reply_id]);

header('Location: post.php?id=' . $post_id);
exit;
