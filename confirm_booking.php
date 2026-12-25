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

$user_id = (int)$_SESSION['user_id'];


/* =====================================================
   CHECK POST REQUEST
===================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: home.php");
    exit;
}


/* =====================================================
   GET PAYMENT METHOD
===================================================== */

$payment_method = isset($_POST['payment_method'])
    ? trim($_POST['payment_method'])
    : '';

$allowed_methods = [
    'UPI',
    'Card',
    'Pay at Salon'
];

if (!in_array($payment_method, $allowed_methods, true)) {
    die("Please select a valid payment method.");
}


/* =====================================================
   CHECK BOOKING SESSION
===================================================== */

if (!isset($_SESSION['booking'])) {
    die("Booking information not found. Please book again.");
}

$booking = $_SESSION['booking'];


/* =====================================================
   GET BOOKING VALUES
===================================================== */

$beautician_id = isset($booking['beautician_id'])
    ? (int)$booking['beautician_id']
    : 0;

$salon_id = isset($booking['salon_id'])
    ? (int)$booking['salon_id']
    : 0;

$service_id = isset($booking['service_id'])
    ? (int)$booking['service_id']
    : 0;

$appointment_date = isset($booking['appointment_date'])
    ? trim($booking['appointment_date'])
    : "";

$appointment_time = isset($booking['appointment_time'])
    ? trim($booking['appointment_time'])
    : "";


/* =====================================================
   BASIC VALIDATION
===================================================== */

if ($beautician_id <= 0) {
    die("Invalid beautician selected.");
}

if ($salon_id <= 0) {
    die("Invalid salon selected.");
}

if ($service_id <= 0) {
    die("Invalid service selected.");
}

if ($appointment_date === "") {
    die("Appointment date is missing.");
}

if ($appointment_time === "") {
    die("Appointment time is missing.");
}


/* =====================================================
   GET SERVICE DETAILS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        service_name,
        price,
        duration
    FROM services
    WHERE service_id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Service query failed: " . $conn->error);
}

$stmt->bind_param("i", $service_id);

if (!$stmt->execute()) {
    die("Service query execution failed: " . $stmt->error);
}

$result = $stmt->get_result();

$service = $result->fetch_assoc();

$stmt->close();

if (!$service) {
    die("Service not found.");
}

$service_name = $service['service_name'];

$amount = (float)$service['price'];

$duration = $service['duration'];


/* =====================================================
   GET BEAUTICIAN DETAILS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        beautician_name,
        specialization,
        salon_id
    FROM beauticians
    WHERE beautician_id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Beautician query failed: " . $conn->error);
}

$stmt->bind_param("i", $beautician_id);

if (!$stmt->execute()) {
    die("Beautician query execution failed: " . $stmt->error);
}

$result = $stmt->get_result();

$beautician = $result->fetch_assoc();

$stmt->close();

if (!$beautician) {
    die("Beautician not found.");
}


/* =====================================================
   CHECK BEAUTICIAN BELONGS TO SALON
===================================================== */

if ((int)$beautician['salon_id'] !== $salon_id) {
    die("Selected beautician does not belong to this salon.");
}


/* =====================================================
   GET SALON DETAILS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        salon_name
    FROM salons
    WHERE salon_id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Salon query failed: " . $conn->error);
}

$stmt->bind_param("i", $salon_id);

if (!$stmt->execute()) {
    die("Salon query execution failed: " . $stmt->error);
}

$result = $stmt->get_result();

$salon = $result->fetch_assoc();

$stmt->close();

if (!$salon) {
    die("Salon not found.");
}


/* =====================================================
   CHECK TIME SLOT
===================================================== */

$stmt = $conn->prepare("
    SELECT appointment_id
    FROM appointments
    WHERE beautician_id = ?
      AND appointment_date = ?
      AND appointment_time = ?
      AND payment_status != 'Cancelled'
    LIMIT 1
");

if (!$stmt) {
    die("Availability query failed: " . $conn->error);
}

$stmt->bind_param(
    "iss",
    $beautician_id,
    $appointment_date,
    $appointment_time
);

if (!$stmt->execute()) {
    die("Availability check failed: " . $stmt->error);
}

$result = $stmt->get_result();

$already_booked = $result->fetch_assoc();

$stmt->close();


if ($already_booked) {

    die("
        <div style='
            font-family: Arial;
            text-align:center;
            padding:80px;
        '>

            <h2 style='color:#d6336c;'>
                This time slot is already booked.
            </h2>

            <p>
                Please go back and select another time.
            </p>

            <a href='appointment.php'
               style='
               display:inline-block;
               padding:12px 25px;
               background:#e83e73;
               color:white;
               text-decoration:none;
               border-radius:8px;
               '>
               Back to Appointment
            </a>

        </div>
    ");

    exit;
}


/* =====================================================
   BOOKING STATUS + PAYMENT STATUS
===================================================== */

$booking_status = "Confirmed";

if ($payment_method === "Pay at Salon") {

    $payment_status = "Pending";

} else {

    $payment_status = "Paid";
}


/* =====================================================
   GENERATE UNIQUE TRANSACTION ID
   ONLY FOR UPI / CARD
===================================================== */

$transaction_id = null;

if ($payment_method === "UPI") {

    do {

        $transaction_id =
            "BHUPI" .
            date("YmdHis") .
            strtoupper(bin2hex(random_bytes(3)));

        $check_stmt = $conn->prepare("
            SELECT payment_id
            FROM payments
            WHERE transaction_id = ?
            LIMIT 1
        ");

        $check_stmt->bind_param(
            "s",
            $transaction_id
        );

        $check_stmt->execute();

        $check_result = $check_stmt->get_result();

        $transaction_exists = $check_result->fetch_assoc();

        $check_stmt->close();

    } while ($transaction_exists);
}


if ($payment_method === "Card") {

    do {

        $transaction_id =
            "BHCARD" .
            date("YmdHis") .
            strtoupper(bin2hex(random_bytes(3)));

        $check_stmt = $conn->prepare("
            SELECT payment_id
            FROM payments
            WHERE transaction_id = ?
            LIMIT 1
        ");

        $check_stmt->bind_param(
            "s",
            $transaction_id
        );

        $check_stmt->execute();

        $check_result = $check_stmt->get_result();

        $transaction_exists = $check_result->fetch_assoc();

        $check_stmt->close();

    } while ($transaction_exists);
}


/* =====================================================
   INSERT APPOINTMENT
===================================================== */

$stmt = $conn->prepare("
    INSERT INTO appointments
    (
        user_id,
        beautician_id,
        salon_id,
        service_id,
        appointment_date,
        appointment_time,
        booking_status,
        payment_status
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("Appointment insert failed: " . $conn->error);
}

$stmt->bind_param(
    "iiiissss",
    $user_id,
    $beautician_id,
    $salon_id,
    $service_id,
    $appointment_date,
    $appointment_time,
    $booking_status,
    $payment_status
);

if (!$stmt->execute()) {
    die("Appointment booking failed: " . $stmt->error);
}

$appointment_id = $conn->insert_id;

$stmt->close();


/* =====================================================
   INSERT PAYMENT
===================================================== */

$stmt = $conn->prepare("
    INSERT INTO payments
    (
        appointment_id,
        amount,
        payment_method,
        transaction_id,
        payment_status
    )
    VALUES (?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("Payment insert failed: " . $conn->error);
}

$stmt->bind_param(
    "idsss",
    $appointment_id,
    $amount,
    $payment_method,
    $transaction_id,
    $payment_status
);

if (!$stmt->execute()) {
    die("Payment record failed: " . $stmt->error);
}

$stmt->close();


/* =====================================================
   CLEAR BOOKING SESSION
===================================================== */

unset($_SESSION['booking']);


/* =====================================================
   DISPLAY VALUES
===================================================== */

$salon_name =
    htmlspecialchars($salon['salon_name']);

$beautician_name =
    htmlspecialchars($beautician['beautician_name']);

$service_name_display =
    htmlspecialchars($service_name);

$payment_method_display =
    htmlspecialchars($payment_method);

$payment_status_display =
    htmlspecialchars($payment_status);

$appointment_date_display =
    htmlspecialchars($appointment_date);

$appointment_time_display =
    htmlspecialchars($appointment_time);

$transaction_id_display =
    $transaction_id
        ? htmlspecialchars($transaction_id)
        : "Not Applicable";

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Beauty Hub | Booking Confirmed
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


    <!-- CONFIRM BOOKING CSS -->

    <link rel="stylesheet"
          href="css/confirm_booking.css">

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
                       class="logout">
                        Logout
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</header>



<!-- =====================================================
     MAIN
===================================================== -->

<main class="confirmation-page">


    <!-- SUCCESS ICON -->

    <div class="success-icon">

        <i class="fa-solid fa-check"></i>

    </div>


    <!-- TITLE -->

    <h1>
        Booking Confirmed!
    </h1>


    <p class="success-message">

        Your appointment has been booked successfully.

        <br>

        We look forward to serving you.

    </p>



    <!-- =================================================
         PAYMENT DETAILS
    ================================================== -->

    <section class="payment-confirmation-card">


        <div class="card-header">

            <i class="fa-solid fa-wallet"></i>

            <h2>
                Payment Details
            </h2>

        </div>


        <!-- AMOUNT -->

        <div class="payment-row">

            <span>

                <i class="fa-solid fa-indian-rupee-sign"></i>

                Amount

            </span>

            <strong class="amount">

                ₹<?php echo number_format($amount, 2); ?>

            </strong>

        </div>


        <!-- PAYMENT METHOD -->

        <div class="payment-row">

            <span>

                <i class="fa-regular fa-credit-card"></i>

                Payment Method

            </span>

            <strong>

                <?php echo $payment_method_display; ?>

            </strong>

        </div>


        <!-- TRANSACTION ID -->

        <?php if ($payment_method !== "Pay at Salon"): ?>

        <div class="payment-row">

            <span>

                <i class="fa-solid fa-receipt"></i>

                Transaction ID

            </span>

            <strong class="transaction-id">

                <?php echo $transaction_id_display; ?>

            </strong>

        </div>

        <?php endif; ?>


        <!-- PAYMENT STATUS -->

        <div class="payment-row">

            <span>

                <i class="fa-solid fa-circle-check"></i>

                Payment Status

            </span>

            <strong class="status">

                <?php echo $payment_status_display; ?>

            </strong>

        </div>


        <!-- APPOINTMENT ID -->

        <div class="payment-row">

            <span>

                <i class="fa-solid fa-calendar-check"></i>

                Appointment ID

            </span>

            <strong>

                #<?php echo $appointment_id; ?>

            </strong>

        </div>


        <!-- INFORMATION -->

        <div class="payment-notice">

            <i class="fa-solid fa-circle-info"></i>

            <div>

                <?php if ($payment_method === "Pay at Salon"): ?>

                    <strong>
                        Payment is pending.
                    </strong>

                    <p>
                        Please visit the salon on your
                        appointment date and complete
                        the payment at the salon.
                    </p>

                <?php else: ?>

                    <strong>
                        Payment completed successfully.
                    </strong>

                    <p>
                        Your payment has been recorded
                        successfully with the transaction
                        reference shown above.
                    </p>

                <?php endif; ?>

            </div>

        </div>


    </section>



    <!-- =================================================
         BOOKING SUMMARY
    ================================================== -->

    <div class="small-summary">

        <span>
            <?php echo $service_name_display; ?>
        </span>

        <span>
            <?php echo $beautician_name; ?>
        </span>

        <span>
            <?php echo $appointment_date_display; ?>
        </span>

        <span>
            <?php echo $appointment_time_display; ?>
        </span>

    </div>



    <!-- =================================================
         BUTTONS
    ================================================== -->

    <div class="action-buttons">


        <a href="my_bookings.php"
           class="primary-btn">

            <i class="fa-solid fa-calendar-days"></i>

            View My Bookings

        </a>


        <a href="home.php"
           class="secondary-btn">

            <i class="fa-solid fa-house"></i>

            Back to Home

        </a>


    </div>


</main>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <div class="footer-container">

        <h2>
            Beauty Hub
        </h2>

        <p>
            Your beauty, our priority.
        </p>

        <div class="social-icons">

            <i class="fa-brands fa-facebook-f"></i>

            <i class="fa-brands fa-instagram"></i>

            <i class="fa-brands fa-twitter"></i>

        </div>

        <p class="copyright">

            © 2026 Beauty Hub.
            All Rights Reserved.

        </p>

    </div>

</footer>


</body>

</html>

<?php

$conn->close();

?>