<?php
require_once 'auth.php';
requireLogin();
requireAdmin();

if (!isset($_GET['id'])) {
    die("Post ID missing.");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>