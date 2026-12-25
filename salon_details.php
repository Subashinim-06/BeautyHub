<?php
session_start();
include("db_connect.php");

// Check salon id
if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$salon_id = $_GET['id'];

// Get Salon Details
$salonQuery = mysqli_query($conn, "
SELECT *
FROM salons
WHERE salon_id='$salon_id'
");

$salon = mysqli_fetch_assoc($salonQuery);

if (!$salon) {
    echo "Salon not found!";
    exit();
}

// Salon Image
$image = "images/salons/salon".$salon['salon_id'].".jpg";

// Total Reviews
$reviewQuery = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM reviews r
JOIN beauticians b
ON r.beautician_id = b.beautician_id
WHERE b.salon_id='$salon_id'
");

$review = mysqli_fetch_assoc($reviewQuery);
$totalReviews = $review['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $salon['salon_name']; ?></title>

<link rel="stylesheet" href="css/salon_details.css">

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<header>

<div class="navbar">

<div class="logo">

<img src="images/logo.png">

<h2>BeautyHub</h2>

</div>

<ul>

<li><a href="home.php">Home</a></li>

<li><a href="salons.php?area=<?php echo $salon['area_id']; ?>">Salons</a></li>

<li><a href="services.php?salon_id=<?php echo $salon['salon_id']; ?>">Services</a></li>

<li><a href="my_bookings.php">My Bookings</a></li>

<li><a href="profile.php">Profile</a></li>

<li><a href="logout.php" class="logout-btn">Logout</a></li>

</ul>

</div>

</header>


<section class="salon-banner">

<h1>
Welcome to
<?php echo $salon['salon_name']; ?>
</h1>

<p>

Premium Beauty |

Professional Staff |

Hygienic Environment

</p>

</section>


<section class="salon-details-section">

<div class="salon-card">


<div class="salon-image">

<img src="<?php echo $image; ?>">

</div>


<div class="salon-info">

<h2>

<?php echo $salon['salon_name']; ?>

</h2>

<p>

<i class="fa-solid fa-location-dot"></i>

<strong>Address :</strong>

<?php echo $salon['address']; ?>

</p>

<p>

<i class="fa-solid fa-phone"></i>

<strong>Contact :</strong>

<?php echo $salon['contact_no']; ?>

</p>

<p>

    <i class="fa-solid fa-star"></i>

    <strong>Rating :</strong>

    <?php echo number_format($salon['rating_avg'], 1); ?>

</p>

<p>

<i class="fa-solid fa-envelope"></i>

<strong>Email :</strong>

<?php echo $salon['email']; ?>

</p>

<p>

<i class="fa-solid fa-circle-info"></i>

<strong>Description :</strong><br>

<?php echo $salon['description']; ?>

</p>

<a
href="services.php?salon_id=<?php echo $salon['salon_id']; ?>"
class="service-btn">

View Services

</a>

</div>

</div>

</section>
<!-- Facilities Section -->

<section class="facilities-section">

<h2>Facilities</h2>

<div class="facility-grid">

<div class="facility-card">
<i class="fa-solid fa-snowflake"></i>
<h4>AC Available</h4>
</div>

<div class="facility-card">
<i class="fa-solid fa-wifi"></i>
<h4>Free WiFi</h4>
</div>

<div class="facility-card">
<i class="fa-solid fa-square-parking"></i>
<h4>Parking</h4>
</div>

<div class="facility-card">
<i class="fa-solid fa-credit-card"></i>
<h4>Card Payment</h4>
</div>

<div class="facility-card">
<i class="fa-solid fa-pump-soap"></i>
<h4>Sanitized Equipment</h4>
</div>

<div class="facility-card">
<i class="fa-solid fa-couch"></i>
<h4>Waiting Lounge</h4>
</div>

<div class="facility-card">
<i class="fa-solid fa-mug-hot"></i>
<h4>Free Refreshments</h4>
</div>

<div class="facility-card">
<i class="fa-solid fa-video"></i>
<h4>CCTV Security</h4>
</div>

</div>

</section>

<!-- Footer -->

<footer>
    <p>© 2026 <span>BeautyHub</span> | All Rights Reserved.</p>
</footer>

</body>

</html>