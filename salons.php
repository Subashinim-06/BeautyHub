<?php
session_start();
include("db_connect.php");

if(!isset($_GET['area']))
{
    header("Location: home.php");
    exit();
}

$area_id = $_GET['area'];

$areaQuery = mysqli_query($conn,"
SELECT *
FROM areas
WHERE area_id='$area_id'
");

$area = mysqli_fetch_assoc($areaQuery);

$salonQuery = mysqli_query($conn,"
SELECT *
FROM salons
WHERE area_id='$area_id'
AND status='Active'
ORDER BY salon_id ASC
");
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Beauty Salons</title>

<link rel="stylesheet"
href="css/salons.css">

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

</head>

<body>

<header>

<div class="navbar">

<div class="logo">

<img src="images/logo.png">

<h2>BeautyHub</h2>

</div>

<ul>

<li>
<a href="home.php">Home</a>
</li>

<li>
<a href="booking.php">
Book Appointment
</a>
</li>

<li>
<a href="logout.php">
Logout
</a>
</li>

</ul>

</div>

</header>

<section class="salon-page">

<div class="top-section">

<div class="area-box">

<h3>

📍 Area :
<?php echo $area['area_name']; ?>

</h3>

<p>

Showing

<?php echo mysqli_num_rows($salonQuery); ?>

Salons

</p>

</div>

<div class="search-box">

<input
type="text"
id="searchSalon"
placeholder="🔍 Search Salon...">

</div>

</div>

<div class="salon-grid">
    <?php

while($salon=mysqli_fetch_assoc($salonQuery))
{

$image = "images/salons/salon".$salon['salon_id'].".jpg";

$reviewQuery = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM reviews r
JOIN beauticians b
ON r.beautician_id = b.beautician_id
WHERE b.salon_id = '".$salon['salon_id']."'
");

$review = mysqli_fetch_assoc($reviewQuery);

$totalReviews = $review['total'];

?>

<div class="salon-card">

<div class="salon-image">

<img
src="<?php echo $image; ?>"
alt="<?php echo $salon['salon_name']; ?>">

</div>

<div class="salon-details">

<h2>

<?php echo $salon['salon_name']; ?>

</h2>

<div class="rating">
    ⭐
    <?php echo number_format($salon['rating_avg'], 1); ?>
</div>

<p>

📍

<?php echo $salon['address']; ?>

</p>

<a
href="salon_details.php?id=<?php echo $salon['salon_id']; ?>"
class="view-btn">

View Details

</a>

</div>

</div>

<?php

}

?>

</div>
<script>

const search = document.getElementById("searchSalon");

search.addEventListener("keyup", function () {

    let value = this.value.toLowerCase().trim();

    let cards = document.querySelectorAll(".salon-card");

    cards.forEach(function(card) {

        let salonName = card.querySelector("h2").innerText.toLowerCase();

        if (salonName.includes(value)) {

            // Keep original CSS layout
            card.style.display = "";

        } else {

            card.style.display = "none";

        }

    });

});

</script>

</section>
<footer>
    <p>© 2026 <span>BeautyHub</span> | All Rights Reserved.</p>
</footer>

</body>

</html>