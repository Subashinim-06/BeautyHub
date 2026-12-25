<?php

session_start();

include("db_connect.php");

if(isset($_POST['login']))
{

   $email = trim($_POST['email']);
$password = $_POST['password'] ?? "";

if(empty($email))
{
    echo "<script>alert('Please Enter Email Address');</script>";
}
else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
    echo "<script>alert('Invalid Email Address');</script>";
}
else if(empty($password))
{
    echo "<script>alert('Please Enter Password');</script>";
}
else if(strlen($password) < 8)
{
    echo "<script>alert('Password must be at least 8 characters');</script>";
}
else
{

   $sql = "SELECT user_id, email, password
        FROM users
        WHERE email = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 1)
{
    $user = mysqli_fetch_assoc($result);

    $stored_password = $user['password'];

    $password_correct = false;

    // New hashed passwords
    if (password_verify($password, $stored_password))
    {
        $password_correct = true;
    }

    // Existing old plain-text passwords
    elseif ($password === $stored_password)
    {
        $password_correct = true;
    }

    if ($password_correct)
    {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['email'] = $user['email'];

        echo "<script>
        alert('Login Successful');
        window.location='home.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Invalid Email or Password');
        </script>";
    }
}
else
{
    echo "<script>
    alert('Invalid Email or Password');
    </script>";
}

mysqli_stmt_close($stmt);
    }

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>BeautyHub | Login</title>

<link rel="stylesheet" href="css/login.css">

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<header>

<div class="container navbar">

<div class="logo">
<img src="images/logo.png">
<h2>Beauty Hub</h2>
</div>

<nav>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="login.php" class="active">Login</a></li>
<li><a href="register.php">Register</a></li>
</ul>
</nav>

</div>

</header>

<section class="login-section">

<div class="login-container">

<h1>Welcome Back</h1>

<p>Login to your BeautyHub Account</p>

<form action="" method="POST" novalidate>

<div class="input-box">
    <i class="fa-solid fa-envelope"></i>

    <input
    type="email"
    name="email"
    placeholder="Email Address"
    required>

</div>
<div class="input-box">

    <i class="fa-solid fa-lock"></i>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Password"
        required>

    <span class="eye-icon" onclick="togglePassword()">
        <i id="eye" class="fa-solid fa-eye"></i>
    </span>

</div>
<button
type="submit"
name="login"
class="btn">

Login

</button>

</form>
<p class="forgot-link">

<a href="forgot_password.php">

Forgot Password?

</a>

</p>

<p class="login-link">

Don't have an account?

<a href="register.php">

Register

</a>

</p>

</div>

</section>

<footer>

<p>

© 2026 <span>BeautyHub</span>. All Rights Reserved.

</p>

</footer>
<script>

function togglePassword(){

    var password = document.getElementById("password");
    var eye = document.getElementById("eye");

    if(password.type === "password"){

        password.type = "text";
        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");

    }else{

        password.type = "password";
        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");

    }

}

</script>

</body>
</html>
