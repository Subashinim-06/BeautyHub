<?php

session_start();

include("db_connect.php");


if(!isset($_GET['id']))
{
    header("Location: home.php");
    exit();
}


$salon_id = $_GET['id'];


// Salon Details

$salonQuery = mysqli_query($conn,"
SELECT *
FROM salons
WHERE salon_id='$salon_id'
");


$salon = mysqli_fetch_assoc($salonQuery);



if(!$salon)
{
    echo "Salon Not Found";
    exit();
}



// Service Categories

$categoryQuery = mysqli_query($conn,"
SELECT *
FROM service_categories
WHERE salon_id='$salon_id'
AND status='Active'
");


?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
Salon Services
</title>


<link rel="stylesheet" href="css/salon_services.css">


</head>


<body>


<header>

<div class="navbar">


<div class="logo">

<img src="images/logo.png">

<h2>BeautyHub</h2>

</div>



<nav>

<a href="home.php">
Home
</a>

<a href="my_bookings.php">
My Booking
</a>

<a href="logout.php">
Logout
</a>


</nav>


</div>

</header>





<section class="service-page">


<h1>

<?php echo $salon['salon_name']; ?>

</h1>


<h2>
Our Services 💖
</h2>




<div class="service-container">


<?php


while($category=mysqli_fetch_assoc($categoryQuery))
{


?>


<div class="service-card">


<h3>

<?php echo $category['category_name']; ?>

</h3>


<p>

<?php echo $category['category_description']; ?>

</p>



<a href="service_details.php?category_id=<?php echo $category['category_id']; ?>">

View Services

</a>


</div>



<?php

}

?>



</div>


</section>


</body>

</html>