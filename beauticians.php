<?php
session_start();

/* ==========================
   DATABASE CONNECTION
========================== */

$conn = new mysqli("localhost", "root", "", "beautyhub_db");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}


/* ==========================
   GET SALON ID
========================== */

$salon_id = isset($_GET['salon_id']) ? (int)$_GET['salon_id'] : 0;
$service_id = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;

if ($salon_id <= 0 || $service_id <= 0) {
    header("Location: home.php");
    exit();
}

/* ==========================
   GET SALON DETAILS
========================== */

$salon_query = "
    SELECT salon_id, salon_name
    FROM salons
    WHERE salon_id = $salon_id
    LIMIT 1
";

$salon_result = $conn->query($salon_query);

if ($salon_result && $salon_result->num_rows > 0) {

    $salon = $salon_result->fetch_assoc();

} else {

    $salon = [
        'salon_id' => $salon_id,
        'salon_name' => 'Beauty Salon'
    ];
}


/* ==========================
   GET BEAUTICIANS
========================== */

$beautician_query = "
    SELECT
        beautician_id,
        salon_id,
        beautician_name,
        specialization,
        experience,
        rating,
        review_count,
        available_time,
        availability,
        status
    FROM beauticians
    WHERE salon_id = $salon_id
    AND status = 'Active'
    ORDER BY beautician_id ASC
";

$beautician_result = $conn->query($beautician_query);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Beauty Hub | Beauticians
    </title>


    <!-- GOOGLE FONTS -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">


    <!-- FONT AWESOME -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <!-- BEAUTICIAN CSS -->

    <link rel="stylesheet"
          href="css/beauticians.css">

</head>


<body>


<!-- ==========================
            HEADER
=========================== -->

<header>

    <div class="navbar">


        <!-- LOGO -->

        <div class="logo">

            <img src="images/logo.png"
                 alt="Beauty Hub Logo">

            <h2>Beauty Hub</h2>

        </div>


        <!-- NAVIGATION -->

        <ul>

            <li>
                <a href="home.php">
                    Home
                </a>
            </li>

            <li>
                <a href="salons.php">
                    Salons
                </a>
            </li>

            <li>
                <a href="service.php">
                    Services
                </a>
            </li>

            <li>
                <a href="my_bookings.php">
                    My Bookings
                </a>
            </li>

            <li>
                <a href="profile.php">
                    Profile
                </a>
            </li>

            <li>
                <a href="logout.php"
                   class="logout-btn">
                    Logout
                </a>
            </li>

        </ul>

    </div>

</header>



<!-- ==========================
       BEAUTICIAN HEADER
=========================== -->

<section class="beautician-header">

    <h1>
        Our Beauticians
    </h1>


    <div class="flower-line">
        ❀
    </div>


    <h3>
        Meet the professionals at
        <span>
            <?php echo htmlspecialchars($salon['salon_name']); ?>
        </span>
    </h3>


    <p>
        Choose your preferred beautician and book your beauty service with confidence.
    </p>

</section>



<!-- ==========================
       BEAUTICIANS SECTION
=========================== -->

<section class="beauticians-section">


    <div class="beauticians-grid">


        <?php

        if ($beautician_result && $beautician_result->num_rows > 0):

            while ($beautician = $beautician_result->fetch_assoc()):

                /*
                 * IMAGE PATH
                 * Database image column is NOT required.
                 *
                 * Example:
                 * beautician_id 1 → beautician1.jpg
                 */
$image_path =
    "images/beauticians/beautician"
    . (($beautician['beautician_id'] - 1) % 4 + 1)
    . ".jpg";


                /*
                 * Availability class
                 */

                $availability =
                    strtolower(trim($beautician['availability']));

        ?>


        <!-- ==========================
             BEAUTICIAN CARD
        =========================== -->

        <div class="beautician-card">


            <!-- IMAGE -->

            <div class="beautician-image">

                <img src="<?php echo htmlspecialchars($image_path); ?>"
                     alt="<?php echo htmlspecialchars($beautician['beautician_name']); ?>"
                     onerror="this.src='images/beauticians/default.jpg';">


                <!-- AVAILABILITY -->

                <?php if ($availability == 'available'): ?>

                    <span class="availability available">
                        <i class="fa-solid fa-circle"></i>
                        Available
                    </span>

                <?php else: ?>

                    <span class="availability busy">
                        <i class="fa-solid fa-circle"></i>
                        Busy
                    </span>

                <?php endif; ?>

            </div>



            <!-- CONTENT -->

            <div class="beautician-content">


                <h2>
                    <?php
                    echo htmlspecialchars(
                        $beautician['beautician_name']
                    );
                    ?>
                </h2>


                <div class="specialization">

                    <i class="fa-solid fa-scissors"></i>

                    <?php
                    echo htmlspecialchars(
                        $beautician['specialization']
                    );
                    ?>

                </div>


                <div class="beautician-details">


                    <!-- EXPERIENCE -->

                    <div class="detail-item">

                        <i class="fa-solid fa-briefcase"></i>

                        <span>
                            <?php
                            echo htmlspecialchars(
                                $beautician['experience']
                            );
                            ?>
                        </span>

                    </div>


                    <!-- RATING -->

                    <div class="detail-item rating">

                        <i class="fa-solid fa-star"></i>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $beautician['rating']
                            );
                            ?>
                        </strong>

                      

                    </div>


                </div>



                <!-- AVAILABLE TIME -->

                <div class="available-time">

                    <i class="fa-regular fa-clock"></i>

                    <?php
                    echo htmlspecialchars(
                        $beautician['available_time']
                    );
                    ?>

                </div>



                <!-- BOOK BUTTON -->

              <?php if ($availability == 'available'): ?>

    <a href="appointment.php?beautician_id=<?php echo $beautician['beautician_id']; ?>&salon_id=<?php echo $salon_id; ?>&service_id=<?php echo $service_id; ?>"
       class="book-btn">

        Book Appointment

        <i class="fa-solid fa-arrow-right"></i>

    </a>

<?php else: ?>

    <button class="book-btn disabled"
            disabled>

        Currently Busy

    </button>

<?php endif; ?>


            </div>

        </div>


        <?php

            endwhile;

        else:

        ?>


            <!-- NO BEAUTICIANS -->

            <div class="no-beauticians">

                <i class="fa-solid fa-face-frown"></i>

                <h2>
                    No Beauticians Available
                </h2>

                <p>
                    There are currently no beauticians available at this salon.
                </p>

            </div>


        <?php endif; ?>


    </div>

</section>



<!-- ==========================
            FOOTER
=========================== -->
<footer>
    <p>© 2026 <span>BeautyHub</span> | All Rights Reserved.</p>
</footer>


</body>
</html>

<?php
$conn->close();
?>