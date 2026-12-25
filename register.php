<?php

include("db_connect.php");

if(isset($_POST['register']))
{

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);
    $address = trim($_POST['address']);

    // Full Name Validation
    if(empty($fullname))
    {
        echo "<script>alert('Please Enter Full Name');</script>";
    }

    // Only letters
    else if(!preg_match("/^[a-zA-Z ]+$/",$fullname))
    {
        echo "<script>alert('Full Name should contain only letters');</script>";
    }

    // Email Validation
    else if(empty($email))
    {
        echo "<script>alert('Please Enter Email Address');</script>";
    }

    else if(!filter_var($email,FILTER_VALIDATE_EMAIL))
    {
        echo "<script>alert('Invalid Email Address');</script>";
    }

    // Phone Validation
    else if(empty($phone))
    {
        echo "<script>alert('Please Enter Phone Number');</script>";
    }

    else if(!preg_match("/^[0-9]{10}$/",$phone))
    {
        echo "<script>alert('Phone Number must be exactly 10 digits');</script>";
    }

    // Password Validation
    else if(empty($password))
    {
        echo "<script>alert('Please Enter Password');</script>";
    }

    else if(strlen($password) < 8)
    {
        echo "<script>alert('Password must be at least 8 characters');</script>";
    }

    // Confirm Password
    else if($password != $confirm)
    {
        echo "<script>alert('Passwords do not match');</script>";
    }

    else
    {

        // Email already exists
        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0)
        {
            echo "<script>alert('Email already exists');</script>";
        }
        else
        {

            $sql = "INSERT INTO users
            (full_name,email,phone,password,address)

            VALUES

            ('$fullname','$email','$phone','$password','$address')";

            if(mysqli_query($conn,$sql))
            {
                echo "<script>
                alert('Registration Successful');
                window.location='login.php';
                </script>";
            }
            else
            {
                die(mysqli_error($conn));
            }

        }

    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>BeautyHub | Register</title>

<link rel="stylesheet" href="css/register.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<header>

    <div class="container navbar">

        <div class="logo">

            <img src="images/logo.png" alt="Logo">

            <h2>Beauty Hub</h2>

        </div>

        <nav>

            <ul>

                <li><a href="index.php">Home</a></li>

                <li><a href="login.php">Login</a></li>

                <li><a href="register.php" class="active">Register</a></li>

            </ul>

        </nav>

    </div>

</header>

<section class="register-section">

<div class="register-wrapper">

<div class="register-image">

<img src="images/register-banner.png" alt="BeautyHub">

</div>

<div class="register-container">

<h1>Create Your Account</h1>

<p>Join BeautyHub Today</p>

<form action="" method="POST" novalidate>
<div class="input-box">
    <i class="fa-solid fa-user"></i>
    <input type="text"
    name="fullname"
    placeholder="Full Name"
    required>
</div>
<div class="input-box">
    <i class="fa-solid fa-envelope"></i>
    <input type="email"
    name="email"
    placeholder="Email Address"
    required>
</div>

<div class="input-box">
    <i class="fa-solid fa-phone"></i>
    <input type="text"
    name="phone"
    placeholder="Phone Number"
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
        <i id="eye1" class="fa-solid fa-eye"></i>
    </span>

</div>

<div class="input-box">

    <i class="fa-solid fa-lock"></i>

    <input
    type="password"
    id="confirm_password"
    name="confirm_password"
    placeholder="Confirm Password"
    required>

    <span class="eye-icon" onclick="toggleConfirmPassword()">
        <i id="eye2" class="fa-solid fa-eye"></i>
    </span>

</div>
<div class="input-box">
    <i class="fa-solid fa-location-dot"></i>
    <textarea
    name="address"
    placeholder="Address"
    rows="4"></textarea>
</div>

<button
type="submit"
name="register"
class="btn btn-primary">

Register

</button>

</form>


<p class="login-link">

Already have an account?

<a href="login.php">

Login

</a>

</p>
</div>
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
    var eye = document.getElementById("eye1");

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

function toggleConfirmPassword(){

    var password = document.getElementById("confirm_password");
    var eye = document.getElementById("eye2");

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