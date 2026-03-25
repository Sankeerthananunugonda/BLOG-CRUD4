<?php
require_once 'config.php';

$msg = "";
$class = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);
    $role = $_POST['role'];

    $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/";

    if(empty($username)||empty($email)||empty($password)||empty($confirm)||empty($role)){
        $msg="All fields required"; $class="error";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $msg="Invalid email"; $class="error";
    }
    elseif(!preg_match($pattern,$password)){
        $msg="Weak password"; $class="error";
    }
    elseif($password!=$confirm){
        $msg="Passwords not matching"; $class="error";
    }
    else{

        $stmt=$pdo->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->execute([$username,$email]);

        if($stmt->rowCount()>0){
            $msg="User already exists"; $class="error";
        }else{
            $hash=password_hash($password,PASSWORD_DEFAULT);

            $stmt=$pdo->prepare("INSERT INTO users(username,email,password,role) VALUES(?,?,?,?)");
            $stmt->execute([$username,$email,$hash,$role]);

            $msg="Registered successfully"; $class="success";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Your CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-center">
<div class="form-card">

<h2>Register</h2>

<p class="<?php echo $class; ?>"><?php echo $msg; ?></p>

<form method="POST" onsubmit="return validateForm()">

<input type="text" name="username" id="username" placeholder="Username">

<input type="email" name="email" id="email" placeholder="Email">

<input type="password" name="password" id="password" placeholder="Password">

<input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password">

<select name="role" id="role">
<option value="">Select Role</option>
<option value="editor">Editor</option>
<option value="admin">Admin</option>
</select>

<button>Register</button>

</form>

<a href="login.php">Login</a>

</div>
</div>

<script>
function validateForm(){

let u=document.getElementById("username").value.trim();
let e=document.getElementById("email").value.trim();
let p=document.getElementById("password").value;
let c=document.getElementById("confirm_password").value;

let pattern=/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

if(u==""||e==""||p==""||c==""){
alert("All fields required"); return false;
}

if(p!==c){
alert("Passwords not match"); return false;
}

if(!pattern.test(p)){
alert("Weak password"); return false;
}

return true;
}
</script>

</body>
</html>