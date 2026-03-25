<?php
require_once 'auth.php';
requireLogin();

if (!isset($_GET['id'])) {
    die("Post ID missing.");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

if ($_SESSION['role'] !== 'admin' && $_SESSION['user_id'] != $post['user_id']) {
    die("Access denied.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $message = "All fields are required.";
    } elseif (strlen($title) < 3) {
        $message = "Title must be at least 3 characters.";
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$title, $content, $id]);

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="page-center">
    <div class="form-card">
        <h2>Edit Post</h2>

        <?php if (!empty($message)): ?>
            <p class="error"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" onsubmit="return validateEditForm()">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($post['title']); ?>">
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content" id="content"><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>

            <button type="submit">Update Post</button>
        </form>

        <p class="bottom-text"><a href="index.php">Back to Dashboard</a></p>
    </div>
</div>

<script>
function validateEditForm() {
    let title = document.getElementById("title").value.trim();
    let content = document.getElementById("content").value.trim();

    if (title === "" || content === "") {
        alert("All fields are required.");
        return false;
    }

    if (title.length < 3) {
        alert("Title must be at least 3 characters.");
        return false;
    }

    return true;
}
</script>
</body>
</html>