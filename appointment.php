<?php

session_start();

include "db_connect.php";

/* =========================
   CHECK LOGIN
========================= */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* =========================
   GET IDs
========================= */

$beautician_id = isset($_GET['beautician_id'])
    ? (int)$_GET['beautician_id']
    : 0;

$salon_id = isset($_GET['salon_id'])
    ? (int)$_GET['salon_id']
    : 0;

$service_id = isset($_GET['service_id'])
    ? (int)$_GET['service_id']
    : 0;


/* =========================
   CHECK BEAUTICIAN
========================= */

$beautician = null;

if ($beautician_id > 0) {

    $stmt = $conn->prepare("
        SELECT 
            beautician_id,
            salon_id,
            beautician_name,
            specialization,
            experience,
            rating,
            review_count,
            availability
        FROM beauticians
        WHERE beautician_id = ?
    ");

    $stmt->bind_param("i", $beautician_id);
    $stmt->execute();

    $result = $stmt->get_result();

    $beautician = $result->fetch_assoc();

    $stmt->close();
}


/* =========================
   IF BEAUTICIAN NOT FOUND
========================= */

if (!$beautician) {

    die("Beautician not found.");

}


/* =========================
   SALON DETAILS
========================= */

$actual_salon_id = $beautician['salon_id'];

$salon = null;

$stmt = $conn->prepare("
    SELECT 
        salon_id,
        salon_name,
        address,
        contact_no
    FROM salons
    WHERE salon_id = ?
");

$stmt->bind_param("i", $actual_salon_id);
$stmt->execute();

$result = $stmt->get_result();

$salon = $result->fetch_assoc();

$stmt->close();


/* =========================
   SERVICE DETAILS
========================= */

$service_name = "Beauty Service";
$service_price = 0;
$service_duration = 0;


if ($service_id > 0) {

    $stmt = $conn->prepare("
        SELECT 
            service_name,
            price,
            duration
        FROM services
        WHERE service_id = ?
    ");

    $stmt->bind_param("i", $service_id);
    $stmt->execute();

    $result = $stmt->get_result();

    $service = $result->fetch_assoc();

    if ($service) {

        $service_name = $service['service_name'];

        $service_price = $service['price'];

        $service_duration = $service['duration'];

    }

    $stmt->close();

}


/* =========================
   CHECK SERVICE
========================= */

if ($service_id <= 0 || empty($service)) {

    die("Service not found.");

}


/* =========================
   TODAY DATE
========================= */

$today = date("Y-m-d");


/* =========================
   TIME SLOTS
========================= */

$time_slots = [

    "09:00 AM",
    "10:00 AM",
    "11:00 AM",

    "12:00 PM",
    "01:00 PM",
    "02:00 PM",

    "03:00 PM",
    "04:00 PM",
    "05:00 PM",

    "06:00 PM",
    "07:00 PM"

];
/* =========================
   SAVE BOOKING & GO PAYMENT
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $appointment_date = $_POST['appointment_date'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';

    if (empty($appointment_date) || empty($appointment_time)) {
        die("Please select appointment date and time.");
    }

    $_SESSION['booking'] = [
        'beautician_id' => $beautician_id,
        'salon_id' => $actual_salon_id,
        'service_id' => $service_id,
        'appointment_date' => $appointment_date,
        'appointment_time' => $appointment_time
    ];

    header("Location: payment.php");
    exit;
}
?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BeautyHub | Book Appointment</title>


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


    <!-- BOOKING CSS -->

    <link rel="stylesheet"
          href="css/appointment.css">

</head>


<body>


<!-- =========================
        HEADER
========================= -->

<header>

    <div class="navbar">


        <!-- LOGO -->

        <div class="logo">

            <img src="images/logo.png"
                 alt="BeautyHub Logo">

            <div>

                <h2>Beauty Hub</h2>

                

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

                <li class="active">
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



<!-- =========================
        MAIN
========================= -->

<main class="booking-page">


    <!-- BACK -->

    <a href="beauticians.php"
       class="back-link">

        <i class="fa-solid fa-arrow-left"></i>

        Back to Beauticians

    </a>



    <!-- TITLE -->

    <h1 class="page-title">
        Book Appointment
    </h1>



    <!-- =========================
         PROGRESS
    ========================= -->

    <div class="progress-container">


        <div class="progress-step active">

            <div class="step-number">
                1
            </div>

            <span>
                Date & Time
            </span>

        </div>


        


        <div class="progress-line"></div>


        <div class="progress-step">

            <div class="step-number">
                2
            </div>

            <span>
                Payment
            </span>

        </div>

    </div>



    <!-- =========================
         BOOKING CONTENT
    ========================= -->

    <form action="payment.php"
          method="POST"
          id="bookingForm">


        <!-- HIDDEN VALUES -->

        <input type="hidden"
               name="beautician_id"
               value="<?php echo $beautician_id; ?>">


        <input type="hidden"
               name="salon_id"
               value="<?php echo $actual_salon_id; ?>">


        <input type="hidden"
               name="service_id"
               value="<?php echo $service_id; ?>">



        <div class="booking-grid">


            <!-- =====================
                 LEFT CARD
            ====================== -->

            <div class="date-card">


                <h3>
                    Select Date
                </h3>


                <div class="calendar-box">


                    <div class="calendar-header">

    <button type="button" id="prevMonth">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <strong id="monthYear"></strong>

    <button type="button" id="nextMonth">
        <i class="fa-solid fa-chevron-right"></i>
    </button>

</div>


                    <input type="date"
                           name="appointment_date"
                           id="appointment_date"
                           min="<?php echo $today; ?>"
                           required>


                    <p class="date-note">

                        <i class="fa-regular fa-calendar"></i>

                        Choose your preferred appointment date.

                    </p>

                </div>

            </div>



            <!-- =====================
                 RIGHT CARD
            ====================== -->

            <div class="time-card">


                <h3>
                    Select Time
                </h3>


                <div class="time-grid">


                    <?php foreach ($time_slots as $index => $time): ?>

                        <label class="time-option">

                            <input type="radio"
                                   name="appointment_time"
                                   value="<?php echo $time; ?>"
                                   required>

                            <span>

                                <?php echo $time; ?>

                            </span>

                        </label>

                    <?php endforeach; ?>


                </div>


                <p class="selected-time">

                    <i class="fa-regular fa-clock"></i>

                    Select an available time slot.

                </p>

            </div>

        </div>



        <!-- =========================
             BOOKING SUMMARY
        ========================= -->

        <div class="booking-summary">


            <div class="summary-info">


                <div class="summary-item">

                    <span>
                        Beautician
                    </span>

                    <strong>
                        <?php echo htmlspecialchars(
                            $beautician['beautician_name']
                        ); ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Specialization
                    </span>

                    <strong>
                        <?php echo htmlspecialchars(
                            $beautician['specialization']
                        ); ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Salon
                    </span>

                    <strong>

                        <?php

                        echo $salon
                            ? htmlspecialchars($salon['salon_name'])
                            : "Beauty Salon";

                        ?>

                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Service
                    </span>

                    <strong>
                        <?php echo htmlspecialchars($service_name); ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>
                        Duration
                    </span>
                    <strong>
    <?php echo htmlspecialchars($service_duration); ?> 
</strong>

               

                </div>


                <div class="summary-item price">

                    <span>
                        Charges
                    </span>

                    <strong>
                        ₹<?php echo number_format($service_price); ?>
                    </strong>

                </div>


            </div>


            <button type="submit"
                    class="next-btn">

                Next

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </div>


    </form>

</main>



<!-- =========================
        FOOTER
========================= -->

<footer>
    <p>© 2026 <span>BeautyHub</span> | All Rights Reserved.</p>
</footer>

<script>
const dateInput = document.getElementById("appointment_date");
const monthYear = document.getElementById("monthYear");
const prevMonth = document.getElementById("prevMonth");
const nextMonth = document.getElementById("nextMonth");

let currentMonth = new Date();

function updateMonth() {

    const month = currentMonth.toLocaleString("en-US", {
        month: "long"
    });

    const year = currentMonth.getFullYear();

    monthYear.textContent = month + " " + year;
}

updateMonth();

nextMonth.addEventListener("click", function(){

    currentMonth.setMonth(currentMonth.getMonth() + 1);

    updateMonth();

    // Select first day of the new month
    const year = currentMonth.getFullYear();
    const month = String(currentMonth.getMonth() + 1).padStart(2, "0");

    dateInput.value = year + "-" + month + "-01";
});

prevMonth.addEventListener("click", function(){

    const today = new Date();

    // Prevent going to previous months
    if (
        currentMonth.getFullYear() === today.getFullYear() &&
        currentMonth.getMonth() === today.getMonth()
    ) {
        return;
    }

    currentMonth.setMonth(currentMonth.getMonth() - 1);

    updateMonth();

    const year = currentMonth.getFullYear();
    const month = String(currentMonth.getMonth() + 1).padStart(2, "0");

    dateInput.value = year + "-" + month + "-01";
});
</script>

</body>

</html>