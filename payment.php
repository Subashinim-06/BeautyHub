<?php

session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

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
   PAYMENT PAGE MUST COME FROM APPOINTMENT PAGE
===================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid booking request.");
}


/* =====================================================
   GET BOOKING DETAILS
===================================================== */

$beautician_id = isset($_POST['beautician_id'])
    ? (int)$_POST['beautician_id']
    : 0;

$salon_id = isset($_POST['salon_id'])
    ? (int)$_POST['salon_id']
    : 0;

$service_id = isset($_POST['service_id'])
    ? (int)$_POST['service_id']
    : 0;

$appointment_date = isset($_POST['appointment_date'])
    ? trim($_POST['appointment_date'])
    : "";

$appointment_time = isset($_POST['appointment_time'])
    ? trim($_POST['appointment_time'])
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

if (empty($appointment_date)) {
    die("Please select appointment date.");
}

if (empty($appointment_time)) {
    die("Please select appointment time.");
}


/* =====================================================
   GET SERVICE DETAILS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        service_id,
        service_name,
        price,
        duration
    FROM services
    WHERE service_id = ?
    LIMIT 1
");

$stmt->bind_param("i", $service_id);
$stmt->execute();

$result = $stmt->get_result();
$service = $result->fetch_assoc();

$stmt->close();


if (!$service) {
    die("Service not found.");
}

$service_name = $service['service_name'];
$service_price = (float)$service['price'];
$service_duration = $service['duration'];


/* =====================================================
   GET BEAUTICIAN DETAILS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        beautician_id,
        salon_id,
        beautician_name,
        specialization
    FROM beauticians
    WHERE beautician_id = ?
    LIMIT 1
");

$stmt->bind_param("i", $beautician_id);
$stmt->execute();

$result = $stmt->get_result();
$beautician = $result->fetch_assoc();

$stmt->close();


if (!$beautician) {
    die("Beautician not found.");
}


/* =====================================================
   CHECK BEAUTICIAN AND SALON
===================================================== */

$actual_salon_id = (int)$beautician['salon_id'];

if ($actual_salon_id !== $salon_id) {
    die("Selected beautician does not belong to this salon.");
}


/* =====================================================
   GET SALON DETAILS
===================================================== */

$stmt = $conn->prepare("
    SELECT
        salon_id,
        salon_name
    FROM salons
    WHERE salon_id = ?
    LIMIT 1
");

$stmt->bind_param("i", $salon_id);
$stmt->execute();

$result = $stmt->get_result();
$salon = $result->fetch_assoc();

$stmt->close();


if (!$salon) {
    die("Salon not found.");
}


/* =====================================================
   GENERATE UNIQUE DEMO TRANSACTION ID
===================================================== */

/*
   IMPORTANT:
   This is a DEMO transaction ID for the college project.
   It is NOT a real bank/UPI UTR number.
*/

$demo_transaction_id =
    "BH" .
    date("YmdHis") .
    strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));


/* =====================================================
   SAVE BOOKING DETAILS IN SESSION
===================================================== */

$_SESSION['booking'] = [

    'user_id' => $user_id,

    'beautician_id' => $beautician_id,

    'salon_id' => $salon_id,

    'service_id' => $service_id,

    'appointment_date' => $appointment_date,

    'appointment_time' => $appointment_time,

    'amount' => $service_price,

    'demo_transaction_id' => $demo_transaction_id

];


/* =====================================================
   DISPLAY VALUES
===================================================== */

$salon_name_display =
    htmlspecialchars($salon['salon_name']);

$beautician_name_display =
    htmlspecialchars($beautician['beautician_name']);

$specialization_display =
    htmlspecialchars($beautician['specialization']);

$service_name_display =
    htmlspecialchars($service_name);

$date_display =
    htmlspecialchars($appointment_date);

$time_display =
    htmlspecialchars($appointment_time);

$duration_display =
    htmlspecialchars($service_duration);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BeautyHub | Payment</title>


    <!-- GOOGLE FONT -->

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


    <!-- PAYMENT CSS -->

    <link rel="stylesheet"
          href="css/payment.css">

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<header>

    <div class="navbar">


        <!-- LOGO -->

        <div class="logo">

            <img src="images/logo.png"
                 alt="BeautyHub Logo">

            <div>

                <h2>
                    Beauty Hub
                </h2>

                

            </div>

        </div>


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
                    <a href="beauticians.php">
                        Beauticians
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

<main class="payment-page">


    <!-- BACK -->

    <a href="appointment.php?beautician_id=<?php echo $beautician_id; ?>&salon_id=<?php echo $salon_id; ?>&service_id=<?php echo $service_id; ?>"
       class="back-link">

        <i class="fa-solid fa-arrow-left"></i>

        Back to Appointment

    </a>


    <!-- TITLE -->

    <h1 class="page-title">

        Complete Your Booking

    </h1>


    <!-- =================================================
         PROGRESS
    ================================================== -->

    <div class="progress-container">

        <div class="progress-step completed">

            <div class="step-number">

                <i class="fa-solid fa-check"></i>

            </div>

            <span>
                Date & Time
            </span>

        </div>


        <div class="progress-line active"></div>


        <div class="progress-step active">

            <div class="step-number">
                2
            </div>

            <span>
                Payment
            </span>

        </div>

    </div>


    <!-- =================================================
         PAYMENT GRID
    ================================================== -->

    <div class="payment-grid">


        <!-- =================================================
             BOOKING DETAILS
        ================================================= -->

        <section class="booking-card">

            <h2>

                <i class="fa-regular fa-calendar-check"></i>

                Booking Details

            </h2>


            <div class="detail-row">

                <span>
                    Salon
                </span>

                <strong>
                    <?php echo $salon_name_display; ?>
                </strong>

            </div>


            <div class="detail-row">

                <span>
                    Beautician
                </span>

                <strong>
                    <?php echo $beautician_name_display; ?>
                </strong>

            </div>


            <div class="detail-row">

                <span>
                    Specialization
                </span>

                <strong>
                    <?php echo $specialization_display; ?>
                </strong>

            </div>


            <div class="detail-row">

                <span>
                    Service
                </span>

                <strong>
                    <?php echo $service_name_display; ?>
                </strong>

            </div>


            <div class="detail-row">

                <span>
                    Date
                </span>

                <strong>
                    <?php echo $date_display; ?>
                </strong>

            </div>


            <div class="detail-row">

                <span>
                    Time
                </span>

                <strong>
                    <?php echo $time_display; ?>
                </strong>

            </div>


            <div class="detail-row">

                <span>
                    Duration
                </span>

                <strong>
                    <?php echo $duration_display; ?>
                </strong>

            </div>

        </section>


        <!-- =================================================
             PAYMENT CARD
        ================================================== -->

        <section class="payment-card">


            <h2>

                <i class="fa-solid fa-credit-card"></i>

                Payment

            </h2>


            <!-- PRICE -->

            <div class="price-box">

                <div>

                    <span>
                        Service Charges
                    </span>

                    <strong>
                        ₹<?php echo number_format($service_price, 2); ?>
                    </strong>

                </div>


                <div class="total-row">

                    <span>
                        Total Amount
                    </span>

                    <strong>
                        ₹<?php echo number_format($service_price, 2); ?>
                    </strong>

                </div>

            </div>


            <!-- PAYMENT METHOD -->

            <h3 class="method-title">

                Select Payment Method

            </h3>


            <form action="confirm_booking.php"
                  method="POST"
                  id="paymentForm">


                <input type="hidden"
                       name="payment_amount"
                       value="<?php echo htmlspecialchars($service_price); ?>">


                <!-- =================================================
                     UPI
                ================================================== -->

                <label class="payment-method">

                    <input type="radio"
                           name="payment_method"
                           value="UPI"
                           required
                           onclick="showPaymentSection('upiSection')">

                    <span class="method-icon">

                        <i class="fa-solid fa-mobile-screen-button"></i>

                    </span>

                    <span class="method-content">

                        <strong>
                            UPI
                        </strong>

                        <small>
                            Scan QR and pay using UPI
                        </small>

                    </span>

                </label>


                <!-- =================================================
                     UPI DETAILS
                ================================================== -->

                <div id="upiSection"
                     class="extra-payment-section">


                    <div class="section-heading">

                        <i class="fa-solid fa-qrcode"></i>

                        <span>
                            Scan & Pay
                        </span>

                    </div>


                    <!-- QR CODE -->

                    <div class="qr-area">

                        <div class="qr-box">

                            <!--
                              Put your actual QR image here:
                              images/payment/upi_qr.png

                              The QR should contain your
                              project/demo UPI payment details.
                            -->

                            <img src="images/payment/upi_qr.png"
                                 alt="UPI QR Code"
                                 class="upi-qr"
                                 onerror="this.style.display='none'; document.getElementById('qrFallback').style.display='flex';">


                            <div id="qrFallback"
                                 class="qr-fallback">

                                <i class="fa-solid fa-qrcode"></i>

                                <strong>
                                    QR CODE
                                </strong>

                                <small>
                                    Add upi_qr.png
                                </small>

                            </div>

                        </div>

                    </div>


                    <div class="amount-to-pay">

                        <span>
                            Amount to Pay
                        </span>

                        <strong>
                            ₹<?php echo number_format($service_price, 2); ?>
                        </strong>

                    </div>


                    <div class="scan-instruction">

                        <i class="fa-solid fa-mobile-screen-button"></i>

                        <p>

                            Open your UPI app, scan the QR code
                            and complete the payment.

                        </p>

                    </div>


                    <!-- AUTOMATIC TRANSACTION ID -->

                    <div class="transaction-generated">

                        <div class="transaction-icon">

                            <i class="fa-solid fa-fingerprint"></i>

                        </div>

                        <div>

                            <span>
                                Transaction ID
                            </span>

                            <strong>
                                <?php echo htmlspecialchars($demo_transaction_id); ?>
                            </strong>

                            <small>
                                Automatically generated for this demo booking
                            </small>

                        </div>

                    </div>


                    <div class="demo-note">

                        <i class="fa-solid fa-circle-info"></i>

                        <p>

                            This college project uses a demo payment flow.
                            The displayed Transaction ID is automatically
                            generated by BeautyHub. It is not a real bank UTR.

                        </p>

                    </div>


                    <div class="verification-note">

                        <i class="fa-solid fa-clock"></i>

                        <p>

                            After submission, your payment will remain
                            <b>Pending</b> until the admin verifies it.

                        </p>

                    </div>


                </div>


                <!-- =================================================
                     CARD
                ================================================== -->

                <label class="payment-method">

                    <input type="radio"
                           name="payment_method"
                           value="Card"
                           onclick="showPaymentSection('cardSection')">

                    <span class="method-icon">

                        <i class="fa-solid fa-credit-card"></i>

                    </span>

                    <span class="method-content">

                        <strong>
                            Debit / Credit Card
                        </strong>

                        <small>
                            Secure demo card payment
                        </small>

                    </span>

                </label>


                <!-- =================================================
                     CARD DETAILS
                ================================================== -->

                <div id="cardSection"
                     class="extra-payment-section">


                    <div class="section-heading">

                        <i class="fa-solid fa-credit-card"></i>

                        <span>
                            Card Payment
                        </span>

                    </div>


                    <div class="secure-payment-heading">

                        <i class="fa-solid fa-shield-halved"></i>

                        <div>

                            <strong>
                                Secure Card Payment
                            </strong>

                            <small>
                                Demo payment gateway
                            </small>

                        </div>

                    </div>


                    <!-- CARD NUMBER -->

                    <div class="card-input-group">

                        <label>
                            Card Number
                        </label>

                        <div class="card-input-wrapper">

                            <i class="fa-regular fa-credit-card"></i>

                            <input type="text"
                                   id="card_number"
                                   placeholder="1234 5678 9012 3456"
                                   maxlength="19"
                                   inputmode="numeric"
                                   autocomplete="off">

                        </div>

                    </div>


                    <!-- CARD DETAILS ROW -->

                    <div class="card-details-row">


                        <div class="card-input-group">

                            <label>
                                Expiry Date
                            </label>

                            <input type="text"
                                   id="expiry_date"
                                   placeholder="MM/YY"
                                   maxlength="5"
                                   inputmode="numeric"
                                   autocomplete="off">

                        </div>


                        <div class="card-input-group">

                            <label>
                                CVV
                            </label>

                            <input type="password"
                                   id="cvv"
                                   placeholder="•••"
                                   maxlength="4"
                                   inputmode="numeric"
                                   autocomplete="off">

                        </div>


                    </div>


                    <div class="card-demo-warning">

                        <i class="fa-solid fa-circle-info"></i>

                        <p>

                            Demo only. Card details are not stored
                            in the BeautyHub database.

                        </p>

                    </div>


                    <!-- AUTOMATIC TRANSACTION ID -->

                    <div class="transaction-generated card-transaction">

                        <div class="transaction-icon">

                            <i class="fa-solid fa-fingerprint"></i>

                        </div>

                        <div>

                            <span>
                                Transaction ID
                            </span>

                            <strong>
                                <?php echo htmlspecialchars($demo_transaction_id); ?>
                            </strong>

                            <small>
                                Automatically generated for this demo payment
                            </small>

                        </div>

                    </div>


                    <div class="verification-note">

                        <i class="fa-solid fa-clock"></i>

                        <p>

                            Payment will remain
                            <b>Pending</b> until admin verification.

                        </p>

                    </div>


                </div>


                <!-- =================================================
                     PAY AT SALON
                ================================================== -->

                <label class="payment-method">

                    <input type="radio"
                           name="payment_method"
                           value="Pay at Salon"
                           onclick="showPaymentSection('salonSection')">

                    <span class="method-icon">

                        <i class="fa-solid fa-store"></i>

                    </span>

                    <span class="method-content">

                        <strong>
                            Pay at Salon
                        </strong>

                        <small>
                            Pay when you visit the salon
                        </small>

                    </span>

                </label>


                <!-- =================================================
                     PAY AT SALON DETAILS
                ================================================== -->

                <div id="salonSection"
                     class="extra-payment-section">


                    <div class="section-heading">

                        <i class="fa-solid fa-store"></i>

                        <span>
                            Pay at Salon
                        </span>

                    </div>


                    <p class="salon-payment-text">

                        You can pay directly at the salon
                        on your appointment date.

                    </p>


                    <div class="salon-confirm-box">

                        <i class="fa-solid fa-circle-check"></i>

                        <div>

                            <strong>
                                Booking can be confirmed immediately
                            </strong>

                            <p>
                                Payment status will remain
                                <b>Pending</b> until payment is
                                received at the salon.
                            </p>

                        </div>

                    </div>


                </div>


                <!-- =================================================
                     INFORMATION
                ================================================== -->

                <div class="notice">

                    <i class="fa-solid fa-circle-info"></i>

                    <p>

                        UPI and Card payments will remain
                        <b>Pending</b> until admin verification.
                        Pay at Salon bookings can be confirmed
                        immediately.

                    </p>

                </div>


                <!-- =================================================
                     SUBMIT
                ================================================== -->

                <button type="submit"
                        class="confirm-btn"
                        id="submitButton">

                    Submit Booking

                    <i class="fa-solid fa-check"></i>

                </button>


            </form>


        </section>


    </div>


</main>


<!-- =====================================================
     FOOTER
===================================================== -->
<footer>
    <p>© 2026 <span>BeautyHub</span> | All Rights Reserved.</p>
</footer>



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>


/* =====================================================
   SHOW PAYMENT SECTION
===================================================== */

function showPaymentSection(sectionId) {

    const sections =
        document.querySelectorAll('.extra-payment-section');

    sections.forEach(function(section) {

        section.style.display = 'none';

    });


    const selectedSection =
        document.getElementById(sectionId);

    if (selectedSection) {

        selectedSection.style.display = 'block';

    }

}


/* =====================================================
   INITIAL STATE
===================================================== */

document.addEventListener('DOMContentLoaded', function() {

    const sections =
        document.querySelectorAll('.extra-payment-section');

    sections.forEach(function(section) {

        section.style.display = 'none';

    });

});


/* =====================================================
   CARD NUMBER FORMATTING
===================================================== */

const cardNumber =
    document.getElementById('card_number');

if (cardNumber) {

    cardNumber.addEventListener('input', function() {

        let value =
            this.value.replace(/\D/g, '');

        value =
            value.substring(0, 16);

        let formatted = '';

        for (let i = 0; i < value.length; i++) {

            if (i > 0 && i % 4 === 0) {

                formatted += ' ';

            }

            formatted += value[i];

        }

        this.value = formatted;

    });

}


/* =====================================================
   EXPIRY DATE FORMATTING
===================================================== */

const expiryDate =
    document.getElementById('expiry_date');

if (expiryDate) {

    expiryDate.addEventListener('input', function() {

        let value =
            this.value.replace(/\D/g, '');

        value =
            value.substring(0, 4);

        if (value.length >= 3) {

            value =
                value.substring(0, 2) +
                '/' +
                value.substring(2);

        }

        this.value = value;

    });

}


/* =====================================================
   CVV - NUMBERS ONLY
===================================================== */

const cvv =
    document.getElementById('cvv');

if (cvv) {

    cvv.addEventListener('input', function() {

        this.value =
            this.value.replace(/\D/g, '');

    });

}


/* =====================================================
   FORM VALIDATION
===================================================== */

document.getElementById('paymentForm')
    .addEventListener('submit', function(event) {


        const selectedMethod =
            document.querySelector(
                'input[name="payment_method"]:checked'
            );


        if (!selectedMethod) {

            alert("Please select a payment method.");

            event.preventDefault();

            return;

        }


        /* =================================================
           UPI
        ================================================= */

        if (selectedMethod.value === 'UPI') {

            const qrImage =
                document.querySelector('.upi-qr');

            /*
              QR image must exist for the demo flow.
            */

            if (
                !qrImage ||
                qrImage.style.display === 'none'
            ) {

                alert(
                    "Please add your UPI QR image first."
                );

                event.preventDefault();

                return;

            }

        }


        /* =================================================
           CARD
        ================================================= */

        if (selectedMethod.value === 'Card') {

            const number =
                document.getElementById('card_number')
                    .value
                    .replace(/\s/g, '');

            const expiry =
                document.getElementById('expiry_date')
                    .value
                    .trim();

            const cvvValue =
                document.getElementById('cvv')
                    .value
                    .trim();


            if (number.length < 16) {

                alert(
                    "Please enter a valid demo card number."
                );

                event.preventDefault();

                return;

            }


            if (expiry.length !== 5) {

                alert(
                    "Please enter a valid expiry date."
                );

                event.preventDefault();

                return;

            }


            if (
                cvvValue.length < 3 ||
                cvvValue.length > 4
            ) {

                alert(
                    "Please enter a valid demo CVV."
                );

                event.preventDefault();

                return;

            }

        }


        /* =================================================
           DISABLE BUTTON
        ================================================= */

        const submitButton =
            document.getElementById('submitButton');

        if (submitButton) {

            submitButton.disabled = true;

            submitButton.innerHTML =
                'Processing... <i class="fa-solid fa-spinner fa-spin"></i>';

        }

    });

</script>


</body>

</html>