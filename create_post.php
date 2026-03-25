<?php
require_once 'auth.php';
requireLogin();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($content)) {
        $message = "Title and content are required.";
    } elseif (strlen($title) < 3) {
        $message = "Title must be at least 3 characters.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $title, $content]);

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="page-center">
    <div class="form-card">
        <h2>Create Post</h2>

        <?php if (!empty($message)): ?>
            <p class="error"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" onsubmit="return validatePostForm()">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" id="title" placeholder="Enter title">
            </div>

            <div class="form-group">
                <label>Content</label>
                <textarea name="content" id="content" placeholder="Enter content"></textarea>
            </div>

            <button type="submit">Create Post</button>
        </form>

        <p class="bottom-text"><a href="index.php">Back to Dashboard</a></p>
    </div>
</div>

<script>
function validatePostForm() {
    let title = document.getElementById("title").value.trim();
    let content = document.getElementById("content").value.trim();

    if (title === "" || content === "") {
        alert("Title and content are required.");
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