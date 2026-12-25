<?php

include("db_connect.php");


if(isset($_POST['reset']))
{

$email = trim($_POST['email']);
$new_password = trim($_POST['new_password']);
$confirm_password = trim($_POST['confirm_password']);



if(empty($email))
{

echo "<script>alert('Please Enter Email');</script>";

}


else if(!filter_var($email,FILTER_VALIDATE_EMAIL))
{

echo "<script>alert('Invalid Email Address');</script>";

}


else if(empty($new_password))
{

echo "<script>alert('Please Enter New Password');</script>";

}


else if(strlen($new_password)<8)
{

echo "<script>alert('Password must be at least 8 characters');</script>";

}


else if($new_password != $confirm_password)
{

echo "<script>alert('Password Not Match');</script>";

}


else
{


$check = mysqli_query($conn,
"SELECT * FROM users WHERE email='$email'");


if(mysqli_num_rows($check)>0)
{


$sql="UPDATE users SET password='$new_password'
WHERE email='$email'";


if(mysqli_query($conn,$sql))
{

echo "<script>

alert('Password Reset Successful');

window.location='login.php';

</script>";

}


}

else
{

echo "<script>

alert('Email Not Found');

</script>";

}


}



}


?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Forgot Password | BeautyHub</title>


<link rel="stylesheet" href="css/forgot.css">


<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">


</head>



<body>


<section class="forgot-section">


<div class="forgot-container">


<h1>Reset Password</h1>


<p>Enter your details to create a new password</p>



<form method="POST">



<div class="input-box">

<input type="email"
name="email"
placeholder="Email Address"
required>

</div>



<div class="input-box">

<input type="password"
name="new_password"
placeholder="New Password"
required>

</div>



<div class="input-box">

<input type="password"
name="confirm_password"
placeholder="Confirm Password"
required>

</div>



<button type="submit"
name="reset">

Reset Password

</button>



<p class="back-login">

<a href="login.php">

Back to Login

</a>

</p>



</form>



</div>


</section>


</body>


</html>