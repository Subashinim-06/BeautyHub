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
   HELPER
===================================================== */

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


/* =====================================================
   GET CURRENT BOOKING
===================================================== */

$sql = "
    SELECT
        a.appointment_id,
        a.appointment_date,
        a.appointment_time,
        a.booking_status,

        s.service_name,
        s.duration,
        s.price,

        b.beautician_name,

        sa.salon_name

    FROM appointments a

    INNER JOIN services s
        ON a.service_id = s.service_id

    INNER JOIN beauticians b
        ON a.beautician_id = b.beautician_id

    INNER JOIN salons sa
        ON a.salon_id = sa.salon_id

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
   CHECK BOOKING STATUS
===================================================== */

if (strtolower($booking['booking_status']) === 'cancelled') {

    header("Location: my_bookings.php");
    exit;
}


/* =====================================================
   RESCHEDULE
===================================================== */

$error = "";

$success = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $new_date = $_POST['new_date'] ?? "";
    $new_time = $_POST['new_time'] ?? "";


    /* ---------------------------------------------
       BASIC VALIDATION
    --------------------------------------------- */

    if (empty($new_date) || empty($new_time)) {

        $error = "Please select both date and time.";

    } else {

        /* -----------------------------------------
           CHECK DATE IS NOT IN THE PAST
        ----------------------------------------- */

        $today = date("Y-m-d");

        if ($new_date < $today) {

            $error = "Please select a future date.";

        } else {

            /* -------------------------------------
               CHECK SAME DATE + TIME
            ------------------------------------- */

            $check_sql = "
                SELECT appointment_id
                FROM appointments
                WHERE appointment_date = ?
                AND appointment_time = ?
                AND appointment_id != ?
                AND booking_status != 'Cancelled'
                LIMIT 1
            ";

            $check_stmt = $conn->prepare($check_sql);

            if (!$check_stmt) {

                $error = "Unable to check time availability.";

            } else {

                $check_stmt->bind_param(
                    "ssi",
                    $new_date,
                    $new_time,
                    $appointment_id
                );

                $check_stmt->execute();

                $check_result = $check_stmt->get_result();

                $existing_booking = $check_result->fetch_assoc();

                $check_stmt->close();


                /* ---------------------------------
                   SLOT ALREADY BOOKED
                --------------------------------- */

                if ($existing_booking) {

                    $error =
                        "This date and time is already booked. Please choose another slot.";

                } else {

                    /* -----------------------------
                       UPDATE APPOINTMENT
                    ----------------------------- */

                    $update_sql = "
                        UPDATE appointments
                        SET
                            appointment_date = ?,
                            appointment_time = ?
                        WHERE appointment_id = ?
                        AND user_id = ?
                    ";

                    $update_stmt = $conn->prepare($update_sql);

                    if (!$update_stmt) {

                        $error =
                            "Unable to reschedule the appointment.";

                    } else {

                        $update_stmt->bind_param(
                            "ssii",
                            $new_date,
                            $new_time,
                            $appointment_id,
                            $user_id
                        );

                        if ($update_stmt->execute()) {

                            $update_stmt->close();

                            header(
                                "Location: my_bookings.php?rescheduled=1"
                            );

                            exit;

                        } else {

                            $error =
                                "Something went wrong. Please try again.";

                            $update_stmt->close();
                        }
                    }
                }
            }
        }
    }
}


/* =====================================================
   DISPLAY CURRENT DATE
===================================================== */

$current_date = date(
    "d M Y",
    strtotime($booking['appointment_date'])
);


/* =====================================================
   DISPLAY CURRENT TIME
===================================================== */

$current_time = date(
    "h:i A",
    strtotime($booking['appointment_time'])
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Beauty Hub | Reschedule Appointment</title>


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


    <!-- RESCHEDULE CSS -->

    <link
        rel="stylesheet"
        href="css/reschedule.css"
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
            Reschedule Appointment
            <span>❧</span>
        </h1>

        <p>
            Choose a new date and time for your appointment
        </p>

    </div>


    <div class="banner-decoration right-decoration">
        ♡
    </div>

</section>



<!-- =====================================================
     MAIN
===================================================== -->

<main class="reschedule-container">


    <!-- ERROR -->

    <?php if (!empty($error)): ?>

        <div class="message error-message">

            <i class="fa-solid fa-circle-exclamation"></i>

            <?php echo e($error); ?>

        </div>

    <?php endif; ?>



    <!-- =================================================
         RESCHEDULE CARD
    ================================================= -->

    <section class="reschedule-card">


        <!-- CARD HEADER -->

        <div class="card-heading">

            <div class="heading-icon">

                <i class="fa-regular fa-calendar-days"></i>

            </div>

            <div>

                <h2>
                    Reschedule Your Appointment
                </h2>

                <p>
                    Update your appointment date and time
                </p>

            </div>

        </div>



        <!-- CURRENT BOOKING -->

        <div class="current-booking">

            <h3>
                Current Appointment
            </h3>


            <div class="current-grid">


                <div class="current-item">

                    <i class="fa-solid fa-scissors"></i>

                    <div>

                        <small>
                            Service
                        </small>

                        <strong>
                            <?php echo e($booking['service_name']); ?>
                        </strong>

                    </div>

                </div>



                <div class="current-item">

                    <i class="fa-solid fa-store"></i>

                    <div>

                        <small>
                            Salon
                        </small>

                        <strong>
                            <?php echo e($booking['salon_name']); ?>
                        </strong>

                    </div>

                </div>



                <div class="current-item">

                    <i class="fa-regular fa-user"></i>

                    <div>

                        <small>
                            Beautician
                        </small>

                        <strong>
                            <?php echo e($booking['beautician_name']); ?>
                        </strong>

                    </div>

                </div>



                <div class="current-item">

                    <i class="fa-regular fa-calendar"></i>

                    <div>

                        <small>
                            Current Date
                        </small>

                        <strong>
                            <?php echo e($current_date); ?>
                        </strong>

                    </div>

                </div>



                <div class="current-item">

                    <i class="fa-regular fa-clock"></i>

                    <div>

                        <small>
                            Current Time
                        </small>

                        <strong>
                            <?php echo e($current_time); ?>
                        </strong>

                    </div>

                </div>



                <div class="current-item">

                    <i class="fa-solid fa-hourglass-half"></i>

                    <div>

                        <small>
                            Duration
                        </small>

                        <strong>
                            <?php echo e($booking['duration']); ?>
                        </strong>

                    </div>

                </div>

            </div>

        </div>



        <!-- =================================================
             NEW DATE & TIME FORM
        ================================================= -->

        <form
            method="POST"
            class="reschedule-form"
        >


            <h3>
                Select New Date & Time
            </h3>


            <div class="form-row">


                <!-- DATE -->

                <div class="form-group">

                    <label for="new_date">

                        <i class="fa-regular fa-calendar"></i>

                        New Date

                    </label>


                    <input
                        type="date"
                        id="new_date"
                        name="new_date"
                        min="<?php echo date('Y-m-d'); ?>"
                        value="<?php echo e($_POST['new_date'] ?? ''); ?>"
                        required
                    >

                </div>



                <!-- TIME -->

                <div class="form-group">

                    <label for="new_time">

                        <i class="fa-regular fa-clock"></i>

                        New Time

                    </label>


                    <select
                        id="new_time"
                        name="new_time"
                        required
                    >

                        <option value="">
                            Select Time
                        </option>

                        <option value="09:00:00">
                            09:00 AM
                        </option>

                        <option value="10:00:00">
                            10:00 AM
                        </option>

                        <option value="11:00:00">
                            11:00 AM
                        </option>

                        <option value="12:00:00">
                            12:00 PM
                        </option>

                        <option value="13:00:00">
                            01:00 PM
                        </option>

                        <option value="14:00:00">
                            02:00 PM
                        </option>

                        <option value="15:00:00">
                            03:00 PM
                        </option>

                        <option value="16:00:00">
                            04:00 PM
                        </option>

                        <option value="17:00:00">
                            05:00 PM
                        </option>

                        <option value="18:00:00">
                            06:00 PM
                        </option>

                        <option value="19:00:00">
                            07:00 PM
                        </option>

                    </select>

                </div>

            </div>



            <!-- INFORMATION -->

            <div class="reschedule-note">

                <i class="fa-solid fa-circle-info"></i>

                <p>
                    Please select a future date and an available time slot.
                    Your existing appointment will be updated with the new
                    date and time.
                </p>

            </div>



            <!-- BUTTONS -->

            <div class="form-actions">

                <a
                    href="my_bookings.php"
                    class="back-btn"
                >

                    <i class="fa-solid fa-arrow-left"></i>

                    Back to My Bookings

                </a>


                <button
                    type="submit"
                    class="reschedule-btn"
                >

                    <i class="fa-regular fa-calendar-check"></i>

                    Confirm Reschedule

                </button>

            </div>


        </form>

    </section>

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

            <span>|</span>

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