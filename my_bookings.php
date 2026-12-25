<?php

session_start();

include "db_connect.php";

/* =====================================================
   CHECK LOGIN
===================================================== */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];


/* =====================================================
   GET USER BOOKINGS
===================================================== */

$sql = "
    SELECT
        a.appointment_id,
        a.user_id,
        a.beautician_id,
        a.salon_id,
        a.service_id,
        a.appointment_date,
        a.appointment_time,
        a.booking_status,
        a.payment_status AS appointment_payment_status,

        s.service_name,
        s.price AS service_price,
        s.duration,

        b.beautician_name,

        sa.salon_name,

        p.amount AS payment_amount,
        p.payment_method,
        p.payment_status AS payment_table_status

    FROM appointments a

    INNER JOIN services s
        ON a.service_id = s.service_id

    INNER JOIN beauticians b
        ON a.beautician_id = b.beautician_id

    INNER JOIN salons sa
        ON a.salon_id = sa.salon_id

    LEFT JOIN payments p
        ON a.appointment_id = p.appointment_id

    WHERE a.user_id = ?

    ORDER BY a.appointment_id DESC
";


$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Booking query failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);

if (!$stmt->execute()) {
    die("Booking query execution failed: " . $stmt->error);
}

$result = $stmt->get_result();

$bookings = [];

while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

$stmt->close();


/* =====================================================
   HELPER FUNCTION
===================================================== */

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


/* =====================================================
   FORMAT DATE
===================================================== */

function formatBookingDate($date)
{
    if (empty($date)) {
        return "-";
    }

    return date("d M Y (l)", strtotime($date));
}


/* =====================================================
   FORMAT TIME
===================================================== */

function formatBookingTime($time)
{
    if (empty($time)) {
        return "-";
    }

    $timestamp = strtotime($time);

    if ($timestamp !== false) {
        return date("h:i A", $timestamp);
    }

    return $time;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Beauty Hub | My Bookings</title>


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


    <!-- MY BOOKINGS CSS -->

    <link rel="stylesheet"
          href="css/my_bookings.css">

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<header class="main-header">

    <div class="navbar">


        <!-- LOGO -->

        <a href="home.php"
           class="logo">

            <img src="images/logo.png"
                 alt="Beauty Hub Logo">

            <span>Beauty Hub</span>

        </a>


        <!-- NAVIGATION -->

        <nav>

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
                    <a href="services.php">
                        Services
                    </a>
                </li>


                <!-- ACTIVE -->

                <li>
                    <a href="my_bookings.php"
                       class="active">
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
                       class="logout">
                        Logout
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</header>


<!-- =====================================================
     PAGE BANNER
===================================================== -->

<section class="page-banner">

    <div class="banner-decoration left-decoration">
        ♡
    </div>

    <div class="banner-content">

        <h1>
            <span>❧</span>
            My Bookings
            <span>❧</span>
        </h1>

        <p>
            Manage your appointments all in one place
        </p>

    </div>

    <div class="banner-decoration right-decoration">
        ♡
    </div>

</section>


<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<main class="bookings-container">


<?php if (empty($bookings)): ?>


    <!-- NO BOOKINGS -->

    <section class="empty-bookings">

        <div class="empty-icon">
            <i class="fa-regular fa-calendar-xmark"></i>
        </div>

        <h2>
            No Bookings Yet
        </h2>

        <p>
            You haven't booked any appointments yet.
        </p>

        <a href="services.php"
           class="book-now-btn">

            <i class="fa-solid fa-calendar-plus"></i>

            Book an Appointment

        </a>

    </section>


<?php else: ?>


    <!-- =================================================
         BOOKING CARDS
    ================================================= -->

    <section class="booking-list">


    <?php foreach ($bookings as $booking): ?>


        <?php

        /* ---------------------------------------------
           AMOUNT
        --------------------------------------------- */

        if (
            isset($booking['payment_amount']) &&
            $booking['payment_amount'] !== null
        ) {

            $amount = (float)$booking['payment_amount'];

        } else {

            $amount = (float)$booking['service_price'];

        }


        /* ---------------------------------------------
           PAYMENT METHOD
        --------------------------------------------- */

        $payment_method =
            !empty($booking['payment_method'])
            ? $booking['payment_method']
            : "Pay at Salon";


        /* ---------------------------------------------
           PAYMENT STATUS
        --------------------------------------------- */

        $payment_status =
            !empty($booking['payment_table_status'])
            ? $booking['payment_table_status']
            : $booking['appointment_payment_status'];


        if (empty($payment_status)) {
            $payment_status = "Pending";
        }


        /* ---------------------------------------------
           BOOKING STATUS
        --------------------------------------------- */

        $booking_status =
            !empty($booking['booking_status'])
            ? $booking['booking_status']
            : "Confirmed";


        /* ---------------------------------------------
           STATUS CLASSES
        --------------------------------------------- */

        $payment_class =
            strtolower($payment_status) === "paid"
            ? "paid"
            : "pending";


        $booking_class =
            strtolower($booking_status) === "confirmed"
            ? "confirmed"
            : "other-status";


        ?>


        <!-- =================================================
             SINGLE BOOKING
        ================================================= -->

        <article class="booking-card">


            <!-- LEFT SECTION -->

            <div class="booking-left">


                <!-- SERVICE ICON -->

                <div class="service-icon">

                    <?php if (stripos($booking['service_name'], 'hair') !== false): ?>

                        <i class="fa-solid fa-scissors"></i>

                    <?php elseif (stripos($booking['service_name'], 'facial') !== false): ?>

                        <i class="fa-solid fa-face-smile"></i>

                    <?php elseif (stripos($booking['service_name'], 'nail') !== false): ?>

                        <i class="fa-solid fa-hand-sparkles"></i>

                    <?php elseif (stripos($booking['service_name'], 'makeup') !== false): ?>

                        <i class="fa-solid fa-wand-magic-sparkles"></i>

                    <?php else: ?>

                        <i class="fa-solid fa-spa"></i>

                    <?php endif; ?>

                </div>


                <!-- SERVICE DETAILS -->

                <div class="service-details">

                    <h2>
                        <?php echo e($booking['service_name']); ?>
                    </h2>


                    <div class="detail-line">

                        <i class="fa-solid fa-store"></i>

                        <span>
                            <?php echo e($booking['salon_name']); ?>
                        </span>

                    </div>


                    <div class="detail-line">

                        <i class="fa-regular fa-user"></i>

                        <span>
                            Beautician:
                            <strong>
                                <?php echo e($booking['beautician_name']); ?>
                            </strong>
                        </span>

                    </div>


                    <div class="detail-line">

                        <i class="fa-regular fa-clock"></i>

                        <span>
                            Duration:
                            <?php echo e($booking['duration']); ?>
                        </span>

                    </div>

                </div>

            </div>


            <!-- MIDDLE SECTION -->

            <div class="booking-middle">


                <div class="info-item">

                    <i class="fa-regular fa-calendar"></i>

                    <div>

                        <small>
                            Date
                        </small>

                        <strong>
                            <?php
                            echo e(
                                formatBookingDate(
                                    $booking['appointment_date']
                                )
                            );
                            ?>
                        </strong>

                    </div>

                </div>


                <div class="info-item">

                    <i class="fa-regular fa-clock"></i>

                    <div>

                        <small>
                            Time
                        </small>

                        <strong>
                            <?php
                            echo e(
                                formatBookingTime(
                                    $booking['appointment_time']
                                )
                            );
                            ?>
                        </strong>

                    </div>

                </div>


                <div class="info-item">

                    <i class="fa-solid fa-tag"></i>

                    <div>

                        <small>
                            Booking ID
                        </small>

                        <strong>
                            #BH<?php echo e($booking['appointment_id']); ?>
                        </strong>

                    </div>

                </div>

            </div>


            <!-- RIGHT SECTION -->

            <div class="booking-right">


                <!-- PRICE -->

                <div class="booking-price">

                    ₹<?php echo number_format($amount, 2); ?>

                </div>


                <!-- PAYMENT METHOD -->

                <div class="status-row">

                    <i class="fa-regular fa-credit-card"></i>

                    <div>

                        <small>
                            Payment Method
                        </small>

                        <strong>
                            <?php echo e($payment_method); ?>
                        </strong>

                    </div>

                </div>


                <!-- PAYMENT STATUS -->

                <div class="status-row">

                    <i class="
                        <?php
                        echo $payment_class === "paid"
                            ? "fa-solid fa-circle-check paid-icon"
                            : "fa-regular fa-clock pending-icon";
                        ?>
                    "></i>

                    <div>

                        <small>
                            Payment Status
                        </small>

                        <span class="
                            status-badge
                            <?php echo e($payment_class); ?>
                        ">

                            <?php echo e($payment_status); ?>

                        </span>

                    </div>

                </div>


                <!-- BOOKING STATUS -->

                <div class="status-row">

                    <i class="fa-solid fa-shield-heart confirmed-icon"></i>

                    <div>

                        <small>
                            Booking Status
                        </small>

                        <span class="
                            status-badge
                            <?php echo e($booking_class); ?>
                        ">

                            <?php echo e($booking_status); ?>

                        </span>

                    </div>

                </div>
                <?php if (strtolower($booking_status) === "completed"): ?>

    <div class="review-action">

        <a href="reviews.php?appointment_id=<?php echo (int)$booking['appointment_id']; ?>"
           class="give-review-btn">

            <i class="fa-solid fa-star"></i>
            Give Review

        </a>

    </div>

<?php endif; ?>


               
            </div>


            <!-- THREE DOTS -->
             <div class="card-menu">

    <button type="button" class="menu-btn">
        <i class="fa-solid fa-ellipsis-vertical"></i>
    </button>

    <div class="booking-menu">

        <a href="reschedule.php?id=<?php echo (int)$booking['appointment_id']; ?>">
            <i class="fa-regular fa-calendar"></i>
            Reschedule
        </a>

        <a href="cancel_booking.php?id=<?php echo (int)$booking['appointment_id']; ?>"
           class="cancel-option">
            <i class="fa-regular fa-circle-xmark"></i>
            Cancel
        </a>

    </div>

</div>



        </article>


    <?php endforeach; ?>


    </section>


    <!-- =================================================
         PLAN AHEAD
    ================================================= -->

    <section class="plan-ahead">

        <div class="plan-icon">

            <i class="fa-regular fa-calendar-days"></i>

        </div>


        <div class="plan-content">

            <h3>
                Plan Ahead!
            </h3>

            <p>
                You can book multiple services on the same day.
                <br>
                We recommend arriving 10 minutes before your appointment.
            </p>

        </div>


        <a href="services.php"
           class="another-booking-btn">

            <i class="fa-solid fa-calendar-plus"></i>

            Book Another Appointment

        </a>

    </section>


<?php endif; ?>


</main>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer">

    <div class="footer-container">


        <!-- BRAND -->

        <div class="footer-brand">

            <div class="footer-logo">

                <img src="images/logo.png"
                     alt="Beauty Hub Logo">

                <span>
                    Beauty Hub
                </span>

            </div>

            <p>
                Your Beauty, Our Priority
            </p>

        </div>


        <!-- QUICK LINKS -->

        <div class="footer-column">

            <h3>
                Quick Links
            </h3>

            <a href="home.php">
                Home
            </a>

            <a href="salons.php">
                Salons
            </a>

            <a href="services.php">
                Services
            </a>

            <a href="my_bookings.php">
                My Bookings
            </a>

        </div>


        <!-- CONTACT -->

        <div class="footer-column">

            <h3>
                Contact Us
            </h3>

            <p>
                <i class="fa-solid fa-phone"></i>
                +91 98765 43210
            </p>

            <p>
                <i class="fa-solid fa-envelope"></i>
                beautyhub@gmail.com
            </p>

            <p>
                <i class="fa-solid fa-location-dot"></i>
                BeautyHub Salon,
                Tirunelveli, Tamil Nadu
            </p>

        </div>


        <!-- SOCIAL -->

        <div class="footer-column">

            <h3>
                Follow Us
            </h3>

            <div class="social-icons">

                <a href="#">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-twitter"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-youtube"></i>
                </a>

            </div>

        </div>

    </div>


    <!-- COPYRIGHT -->

    <div class="footer-bottom">

        <p>
            © 2026 Beauty Hub. All Rights Reserved.
        </p>

        <div>

            <a href="#">
                Privacy Policy
            </a>

            <span>|</span>

            <a href="#">
                Terms & Conditions
            </a>

        </div>

    </div>

</footer>
<script>

document.addEventListener("DOMContentLoaded", function () {

    const menuButtons = document.querySelectorAll(".menu-btn");

    menuButtons.forEach(function (button) {

        button.addEventListener("click", function (event) {

            event.stopPropagation();

            const menu = this.nextElementSibling;

            document.querySelectorAll(".booking-menu").forEach(function (otherMenu) {

                if (otherMenu !== menu) {
                    otherMenu.classList.remove("show");
                }

            });

            menu.classList.toggle("show");

        });

    });


    /* Click anywhere outside → close menu */

    document.addEventListener("click", function () {

        document.querySelectorAll(".booking-menu").forEach(function (menu) {

            menu.classList.remove("show");

        });

    });

});

</script>

</body>

</html>


<?php

$conn->close();

?>