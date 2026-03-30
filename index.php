<?php
session_start();

$error = "";

// Correct password
$correct_password = "kibriya123";

// Login check
if(isset($_POST['login'])){
    if($_POST['password'] === $correct_password){
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Wrong Password!";
        header("Location: index.php"); // redirect
        exit();
    }
}

// Show error once
if(isset($_SESSION['error'])){
    $error = $_SESSION['error'];
    unset($_SESSION['error']); // ye line IMPORTANT hai
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code Saver Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div>
    <h1 class="title-main">Code Saver</h1>
</div>
<div class="container">
    <h2>Login</h2>
    <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="password" name="password" placeholder="Enter Password" required>
        <button name="login">Login</button>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>