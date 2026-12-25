<?php
$conn = new mysqli("localhost", "root", "", "beautyhub_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$salon_id = isset($_GET['salon_id']) ? (int) $_GET['salon_id'] : 0;
$category_id = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;

if ($salon_id <= 0 || $category_id <= 0) {
    header("Location: home.php");
    exit;
}

if ($category_id <= 0) {
    header("Location: services.php?salon_id=" . $salon_id);
    exit;
}

/* Get selected category name */
$category_sql = "SELECT category_name
                 FROM service_categories
                 WHERE category_id = ?
                 AND status = 'Active'";

$category_stmt = $conn->prepare($category_sql);
$category_stmt->bind_param("i", $category_id);
$category_stmt->execute();

$category_result = $category_stmt->get_result();

if ($category_result->num_rows === 0) {
    header("Location: services.php?salon_id=" . $salon_id);
    exit;
}

$category = $category_result->fetch_assoc();
$category_name = $category['category_name'];

/* Get services under selected category */
$service_sql = "SELECT service_id, service_name, price, duration, description
                FROM services
                WHERE category_id = ?
                ORDER BY service_id ASC";

$service_stmt = $conn->prepare($service_sql);
$service_stmt->bind_param("i", $category_id);
$service_stmt->execute();

$services = $service_stmt->get_result();

/* ==========================
   SERVICE IMAGES
========================== */

$service_images = [

    "Hair Cut" => "images/sub_services/hair-cut.jpg",
    "Hair Spa" => "images/sub_services/hair-spa.jpg",
    "Hair Coloring" => "images/sub_services/hair-coloring.jpg",
    "Hair Smoothening" => "images/sub_services/hair-smoothening.jpg",
    "Hair Styling" => "images/sub_services/hair-styling.jpg",

    "Fruit Facial" => "images/sub_services/fruit-facial.jpg",
    "Gold Facial" => "images/sub_services/gold-facial.jpg",
    "Diamond Facial" => "images/sub_services/diamond-facial.jpg",
    "Cleanup" => "images/sub_services/cleanup.jpg",
    "De-Tan Facial" => "images/sub_services/de-tan-facial.jpg",

    "Party Makeup" => "images/sub_services/party-makeup.jpg",
    "HD Makeup" => "images/sub_services/hd-makeup.jpg",
    "Airbrush Makeup" => "images/sub_services/airbrush-makeup.jpg",
    "Engagement Makeup" => "images/sub_services/engagement-makeup.jpg",
    "Reception Makeup" => "images/sub_services/reception-makeup.jpg",

    "Manicure" => "images/sub_services/manicure.jpg",
    "Pedicure" => "images/sub_services/pedicure.jpg",
    "Gel Polish" => "images/sub_services/gel-polish.jpg",
    "Nail Extension" => "images/sub_services/nail-extension.jpg",
    "Nail Art" => "images/sub_services/nail-art.jpg",

    "Bridal Makeup" => "images/sub_services/bridal-makeup.jpg",
    "Bridal Hair Styling" => "images/sub_services/bridal-hair-styling.jpg",
    "Saree Draping" => "images/sub_services/saree-draping.jpg",
    "Bridal Package" => "images/sub_services/bridal-package.jpg",

    
    "Eyebrow Threading" => "images/sub_services/eyebrow-threading.jpg",
    "Upper Lip" => "images/sub_services/upper-lip.jpg",
    "Full Face Threading" => "images/sub_services/fullface-threading.jpg",
    "Hand Waxing" => "images/sub_services/hand-waxing.jpg",
    "Leg Waxing" => "images/sub_services/leg-waxing.jpg",

    
    "Head Massage" => "images/sub_services/head-massage.jpg",
    "Body Spa" => "images/sub_services/body-spa.jpg",
    "Aroma Massage" => "images/sub_services/aroma-massage.jpg",
    "Foot Spa" => "images/sub_services/foot-spa.jpg",
    "Relaxation Therapy" => "images/sub_services/relaxation-therapy.jpg",
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category_name); ?> | Beauty Hub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="css/sub_services.css">
</head>

<body>

<header>
    <div class="navbar">
        <a href="home.php" class="logo">
            <img src="images/logo.png" alt="Beauty Hub Logo">
            <h2>Beauty Hub</h2>
        </a>

        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="salons.php">Salons</a></li>
            <li class="active">
                <a href="services.php?salon_id=<?php echo $salon_id; ?>">Services</a>
            </li>
            <li><a href="my_bookings.php">My Bookings</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
    </div>
</header>

<main>
    <section class="page-heading">
        <a class="back-link" href="services.php?salon_id=<?php echo $salon_id; ?>">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Services
        </a>

        <p class="small-title">Choose your favourite service</p>
        <h1><?php echo htmlspecialchars($category_name); ?> Services</h1>
        <div class="flower-line">✦</div>
        <p>Select a service and continue your booking.</p>
    </section>

    <section class="sub-services-section">
        <div class="sub-services-grid">

            <?php if ($services->num_rows > 0): ?>
                <?php while ($service = $services->fetch_assoc()): ?>
<?php
$image_path = $service_images[$service['service_name']]
    ?? 'images/sub_services/default-service.jpg';
?>
                    <article class="sub-service-card">
                        <div class="service-image">
    <img src="<?php echo htmlspecialchars($image_path); ?>"
         alt="<?php echo htmlspecialchars($service['service_name']); ?>">
</div>
                        <div class="service-details">
                            <h2><?php echo htmlspecialchars($service['service_name']); ?></h2>

                            <p><?php echo htmlspecialchars($service['description']); ?></p>

                            <div class="service-info">
                                <span>
                                    <i class="fa-solid fa-indian-rupee-sign"></i>
                                    <?php echo number_format($service['price'], 0); ?>
                                </span>

                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    <?php echo htmlspecialchars($service['duration']); ?>
                                </span>
                            </div>

                            <a class="select-btn"
                               href="beauticians.php?salon_id=<?php echo $salon_id; ?>&category_id=<?php echo $category_id; ?>&service_id=<?php echo $service['service_id']; ?>">
                                Select Service
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>

                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-services">No services are available in this category.</p>
            <?php endif; ?>

        </div>
    </section>
</main>

<footer>
    <p>© 2026 Beauty Hub. All Rights Reserved.</p>
</footer>

</body>
</html>