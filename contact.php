<?php

include("db_connect.php");

if(isset($_POST['send']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$message=$_POST['message'];

$sql="INSERT INTO contact_messages
(name,email,phone,message)

VALUES

('$name','$email','$phone','$message')";

if(mysqli_query($conn,$sql))
{

echo "<script>

alert('Message Sent Successfully');

</script>";

}
else
{

echo "<script>

alert('Failed');

</script>";

}

}

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact | BeautyHub</title>

<link rel="stylesheet" href="css/contact.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
<li><a href="about.php">About</a></li>
<li><a href="contact.php" class="active">Contact</a></li>
<li><a href="login.php">Login</a></li>
</ul>
</nav>

</div>

</header>

<section class="contact-banner">

<h1>Contact BeautyHub</h1>

<p>We'd Love To Hear From You</p>

</section>

<section class="contact-cards">

<div class="contact-card">
<h2>📍 Address</h2>
<p>BeautyHub Salon,<br>Tirunelveli,<br>Tamil Nadu</p>
</div>

<div class="contact-card">
<h2>📞 Phone</h2>
<p>+91 98765 43210</p>
</div>

<div class="contact-card">
<h2>📧 Email</h2>
<p>beautyhub@gmail.com</p>
</div>

</section>

<section class="contact-form-section">

<div class="contact-form">

<h2>Send Message</h2>

<form method="POST" action="">

<input 
type="text"
name="name"
placeholder="Your Name"
required>


<input 
type="email"
name="email"
placeholder="Your Email"
required>


<input 
type="text"
name="phone"
placeholder="Phone Number"
required>


<textarea 
name="message"
rows="5"
placeholder="Your Message"
required></textarea>


<button 
type="submit"
name="send"
class="btn btn-primary">

Send Message

</button>

</form>

</div>

</section>

<footer>

<p>

© 2026 <span>BeautyHub</span>

</p>

</footer>

</body>
</html>