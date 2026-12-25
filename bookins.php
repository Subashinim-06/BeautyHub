<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment | BeautyHub</title>

<link rel="stylesheet" href="css/booking.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>

<section class="booking-hero">

<div class="overlay">

<h1>Book Your Appointment</h1>

<p>Select your area to discover nearby beauty salons.</p>

<form action="salons.php" method="GET">

<div class="booking-box">

<h2>Select Your Area</h2>

<select name="area" required>

<option value="">-- Select Area --</option>

<option value="Tirunelveli">Tirunelveli</option>

<option value="Palayamkottai">Palayamkottai</option>

<option value="Melapalayam">Melapalayam</option>

<option value="Vannarpettai">Vannarpettai</option>

<option value="Anna Nagar">Anna Nagar</option>

</select>

<button type="submit">
Search Salons
</button>

</div>

</form>

</div>

</section>

</body>
</html>