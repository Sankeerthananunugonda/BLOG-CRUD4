<?php
require_once 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input = trim($_POST['input']); // username or email
    $password = trim($_POST['password']);

    if (empty($input) || empty($password)) {
        $message = "All fields are required.";
    } else {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$input, $input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php");
            exit();

        } else {
            $message = "Invalid username/email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-center">
    <div class="form-card">

        <h2>Login</h2>

        <?php if (!empty($message)): ?>
            <p class="error"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" onsubmit="return validateLoginForm()">

            <label>Username or Email</label>
            <input type="text" name="input" id="input" placeholder="Enter username or email">

            <label>Password</label>
            <input type="password" name="password" id="password" placeholder="Enter password">

            <button type="submit">Login</button>

        </form>

        <div class="bottom-link">
            <p>Don't have an account? <a href="register.php">Register</a></p>
        </div>

    </div>
</div>

<script>
function validateLoginForm() {
    let input = document.getElementById("input").value.trim();
    let password = document.getElementById("password").value.trim();

    if (input === "" || password === "") {
        alert("All fields are required.");
        return false;
    }

    return true;
}
</script>

</body>
</html>