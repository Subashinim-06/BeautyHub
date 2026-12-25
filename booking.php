<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Appointment | BeautyHub</title>

<link rel="stylesheet" href="css/booking.css">

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<header>

<div class="container navbar">

<div class="logo">
<img src="images/logo.png" alt="">
<h2>BeautyHub</h2>
</div>

<nav>
<ul>
<li><a href="home.php">Home</a></li>
<li><a href="booking.php" class="active">Book Appointment</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>
</nav>

</div>

</header>

<section class="booking-hero">

<div class="overlay">

<div class="hero-content">

<h1>Book Your Appointment</h1>

<p>      Select your area to discover nearby beauty salons.</p>

</div>

</div>

</section>

<section class="booking-area">

<h2>Select Your Area</h2>

<form action="salons.php" method="GET">

<select name="area" required>
    <option value="" disabled selected>-- Select Your Area --</option>

<option value="6">Tenkasi</option>
<option value="7">Tirunelveli</option>
<option value="8">Thoothukudi</option>
<option value="9">Madurai</option>
<option value="10">Chennai</option>

</select>

<br><br>

<button class="btn" type="submit">
Search Salons
</button>

</form>

</section>
<footer>
    <p>© 2026 <span>BeautyHub</span> | All Rights Reserved.</p>
</footer>
</body>
</html>