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
   GET APPOINTMENT ID
===================================================== */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: my_bookings.php");
    exit;
}

$appointment_id = (int) $_GET['id'];


/* =====================================================
   GET BOOKING DETAILS
   IMPORTANT:
   Check appointment belongs to logged-in user
===================================================== */

$sql = "
    SELECT
        a.appointment_id,
        a.user_id,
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

    WHERE a.appointment_id = ?
      AND a.user_id = ?

    LIMIT 1
";


$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Booking query failed: " . $conn->error);
}

$stmt->bind_param(
    "ii",
    $appointment_id,
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

$booking = $result->fetch_assoc();

$stmt->close();


/* =====================================================
   BOOKING NOT FOUND
===================================================== */

if (!$booking) {
    header("Location: my_bookings.php");
    exit;
}


/* =====================================================
   HELPER FUNCTION
===================================================== */

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}


/* =====================================================
   FORMAT DATE
===================================================== */

function formatBookingDate($date)
{
    if (empty($date)) {
        return "-";
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return $date;
    }

    return date("d M Y (l)", $timestamp);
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


/* =====================================================
   AMOUNT
===================================================== */

if (
    isset($booking['payment_amount']) &&
    $booking['payment_amount'] !== null
) {
    $amount = (float) $booking['payment_amount'];
} else {
    $amount = (float) $booking['service_price'];
}


/* =====================================================
   PAYMENT METHOD
===================================================== */

$payment_method =
    !empty($booking['payment_method'])
    ? $booking['payment_method']
    : "Pay at Salon";


/* =====================================================
   PAYMENT STATUS
===================================================== */

$payment_status =
    !empty($booking['payment_table_status'])
    ? $booking['payment_table_status']
    : $booking['appointment_payment_status'];

if (empty($payment_status)) {
    $payment_status = "Pending";
}


/* =====================================================
   BOOKING STATUS
===================================================== */

$booking_status =
    !empty($booking['booking_status'])
    ? $booking['booking_status']
    : "Confirmed";


/* =====================================================
   CHECK IF ALREADY CANCELLED
===================================================== */

$is_cancelled =
    strtolower(trim($booking_status)) === "cancelled";


/* =====================================================
   CHECK IF ALREADY COMPLETED
===================================================== */

$is_completed =
    strtolower(trim($booking_status)) === "completed";


/* =====================================================
   CANCEL BOOKING
===================================================== */

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['confirm_cancel'])
) {

    /* ---------------------------------------------
       Make sure this booking still belongs to user
    --------------------------------------------- */

    $check_sql = "
        SELECT
            appointment_id,
            booking_status
        FROM appointments
        WHERE appointment_id = ?
          AND user_id = ?
        LIMIT 1
    ";

    $check_stmt = $conn->prepare($check_sql);

    if (!$check_stmt) {
        die("Check query failed: " . $conn->error);
    }

    $check_stmt->bind_param(
        "ii",
        $appointment_id,
        $user_id
    );

    $check_stmt->execute();

    $check_result = $check_stmt->get_result();

    $current_booking = $check_result->fetch_assoc();

    $check_stmt->close();


    /* ---------------------------------------------
       Booking does not exist
    --------------------------------------------- */

    if (!$current_booking) {

        header("Location: my_bookings.php");
        exit;
    }


    /* ---------------------------------------------
       Already cancelled
    --------------------------------------------- */

    if (
        strtolower(trim($current_booking['booking_status']))
        === "cancelled"
    ) {

        header(
            "Location: my_bookings.php?cancelled=already"
        );

        exit;
    }


    /* ---------------------------------------------
       Already completed
    --------------------------------------------- */

    if (
        strtolower(trim($current_booking['booking_status']))
        === "completed"
    ) {

        header(
            "Location: my_bookings.php?cancelled=completed"
        );

        exit;
    }


    /* ---------------------------------------------
       Update booking status
    --------------------------------------------- */

    $update_sql = "
        UPDATE appointments

        SET booking_status = 'Cancelled'

        WHERE appointment_id = ?
          AND user_id = ?
          AND booking_status NOT IN ('Cancelled', 'Completed')
    ";


    $update_stmt = $conn->prepare($update_sql);

    if (!$update_stmt) {
        die("Cancel query failed: " . $conn->error);
    }


    $update_stmt->bind_param(
        "ii",
        $appointment_id,
        $user_id
    );


    if ($update_stmt->execute()) {

        $update_stmt->close();

        header(
            "Location: my_bookings.php?cancelled=success"
        );

        exit;

    } else {

        $update_stmt->close();

        $error_message =
            "Unable to cancel your booking. Please try again.";
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Beauty Hub | Cancel Booking</title>


    <!-- GOOGLE FONTS -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    <!-- CANCEL BOOKING CSS -->

    <link
        rel="stylesheet"
        href="css/cancel_booking.css"
    >

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<header class="main-header">

    <div class="navbar">


        <!-- LOGO -->

        <a
            href="home.php"
            class="logo"
        >

            <img
                src="images/logo.png"
                alt="Beauty Hub Logo"
            >

            <span>
                Beauty Hub
            </span>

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

                <li>
                    <a
                        href="my_bookings.php"
                        class="active"
                    >
                        My Bookings
                    </a>
                </li>

                <li>
                    <a href="profile.php">
                        Profile
                    </a>
                </li>

                <li>
                    <a
                        href="logout.php"
                        class="logout"
                    >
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

            Cancel Booking

            <span>❧</span>

        </h1>


        <p>
            Manage your appointment with Beauty Hub
        </p>

    </div>


    <div class="banner-decoration right-decoration">
        ♡
    </div>

</section>


<!-- =====================================================
     MAIN
===================================================== -->

<main class="cancel-container">


<?php if (isset($error_message)): ?>


    <!-- ERROR -->

    <section class="cancel-card error-card">

        <div class="error-icon">

            <i class="fa-solid fa-triangle-exclamation"></i>

        </div>


        <h2>
            Something went wrong
        </h2>


        <p>
            <?php echo e($error_message); ?>
        </p>


        <a
            href="my_bookings.php"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to My Bookings

        </a>

    </section>


<?php elseif ($is_cancelled): ?>


    <!-- ALREADY CANCELLED -->

    <section class="cancel-card">

        <div class="cancelled-icon">

            <i class="fa-solid fa-circle-check"></i>

        </div>


        <h2>
            Booking Already Cancelled
        </h2>


        <p>
            This appointment has already been cancelled.
        </p>


        <a
            href="my_bookings.php"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to My Bookings

        </a>

    </section>


<?php elseif ($is_completed): ?>


    <!-- COMPLETED -->

    <section class="cancel-card">

        <div class="completed-icon">

            <i class="fa-solid fa-circle-check"></i>

        </div>


        <h2>
            Booking Already Completed
        </h2>


        <p>
            A completed appointment cannot be cancelled.
        </p>


        <a
            href="my_bookings.php"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to My Bookings

        </a>

    </section>


<?php else: ?>


    <!-- =================================================
         CANCEL CONFIRMATION CARD
    ================================================= -->

    <section class="cancel-card">


        <!-- CANCEL ICON -->

        <div class="warning-icon">

            <i class="fa-regular fa-calendar-xmark"></i>

        </div>


        <h2>
            Cancel Your Appointment?
        </h2>


        <p class="confirmation-text">

            Are you sure you want to cancel this appointment?

            <br>

            This action will update your booking status to
            <strong>Cancelled</strong>.

        </p>


        <!-- =================================================
             BOOKING DETAILS
        ================================================= -->

        <div class="booking-summary">


            <!-- SERVICE -->

            <div class="summary-row">

                <div class="summary-icon">

                    <i class="fa-solid fa-spa"></i>

                </div>


                <div class="summary-content">

                    <small>
                        Service
                    </small>

                    <strong>
                        <?php
                        echo e(
                            $booking['service_name']
                        );
                        ?>
                    </strong>

                </div>

            </div>


            <!-- SALON -->

            <div class="summary-row">

                <div class="summary-icon">

                    <i class="fa-solid fa-store"></i>

                </div>


                <div class="summary-content">

                    <small>
                        Salon
                    </small>

                    <strong>
                        <?php
                        echo e(
                            $booking['salon_name']
                        );
                        ?>
                    </strong>

                </div>

            </div>


            <!-- BEAUTICIAN -->

            <div class="summary-row">

                <div class="summary-icon">

                    <i class="fa-regular fa-user"></i>

                </div>


                <div class="summary-content">

                    <small>
                        Beautician
                    </small>

                    <strong>
                        <?php
                        echo e(
                            $booking['beautician_name']
                        );
                        ?>
                    </strong>

                </div>

            </div>


            <!-- DATE -->

            <div class="summary-row">

                <div class="summary-icon">

                    <i class="fa-regular fa-calendar"></i>

                </div>


                <div class="summary-content">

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


            <!-- TIME -->

            <div class="summary-row">

                <div class="summary-icon">

                    <i class="fa-regular fa-clock"></i>

                </div>


                <div class="summary-content">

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


            <!-- BOOKING ID -->

            <div class="summary-row">

                <div class="summary-icon">

                    <i class="fa-solid fa-tag"></i>

                </div>


                <div class="summary-content">

                    <small>
                        Booking ID
                    </small>

                    <strong>
                        #BH<?php
                        echo e(
                            $booking['appointment_id']
                        );
                        ?>
                    </strong>

                </div>

            </div>


            <!-- AMOUNT -->

            <div class="summary-row">

                <div class="summary-icon">

                    <i class="fa-solid fa-indian-rupee-sign"></i>

                </div>


                <div class="summary-content">

                    <small>
                        Amount
                    </small>

                    <strong class="amount">
                        ₹<?php
                        echo number_format(
                            $amount,
                            2
                        );
                        ?>
                    </strong>

                </div>

            </div>


        </div>


        <!-- =================================================
             NOTICE
        ================================================= -->

        <div class="cancel-notice">

            <i class="fa-solid fa-circle-info"></i>

            <p>

                Your booking will be marked as
                <strong>Cancelled</strong>.

                You can make a new appointment anytime
                from the Services page.

            </p>

        </div>


        <!-- =================================================
             BUTTONS
        ================================================= -->

        <form
            method="POST"
            action=""
            class="cancel-form"
        >


            <a
                href="my_bookings.php"
                class="keep-btn"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Keep Booking

            </a>


            <button
                type="submit"
                name="confirm_cancel"
                value="1"
                class="confirm-cancel-btn"
            >

                <i class="fa-regular fa-circle-xmark"></i>

                Confirm Cancellation

            </button>


        </form>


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

                <img
                    src="images/logo.png"
                    alt="Beauty Hub Logo"
                >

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
                info@beautyhub.com
            </p>

            <p>
                <i class="fa-solid fa-location-dot"></i>
                123, Beauty Street,
                Chennai, Tamil Nadu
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

            <span>
                |
            </span>

            <a href="#">
                Terms & Conditions
            </a>

        </div>

    </div>

</footer>


</body>

</html>


<?php

$conn->close();

?>