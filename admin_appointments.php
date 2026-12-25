<?php

session_start();
include("db_connect.php");

/* =========================
   ADMIN LOGIN CHECK
========================= */

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}


/* =========================
   HELPER FUNCTION
========================= */

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


/* =========================
   STATUS UPDATE
========================= */

if (isset($_POST['update_status'])) {

    $appointment_id = (int)($_POST['appointment_id'] ?? 0);
    $new_status = $_POST['booking_status'] ?? '';

    $allowed_statuses = [
        'Confirmed',
        'Completed',
        'Cancelled'
    ];

    if (
        $appointment_id > 0 &&
        in_array($new_status, $allowed_statuses, true)
    ) {

        $sql = "UPDATE appointments
                SET booking_status = ?
                WHERE appointment_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $new_status,
                $appointment_id
            );

            mysqli_stmt_execute($stmt);

            mysqli_stmt_close($stmt);

            header("Location: admin_appointments.php?updated=1");
            exit;
        }
    }

    header("Location: admin_appointments.php?error=1");
    exit;
}


/* =========================
   DELETE / REMOVE
   NOT USED
========================= */


/* =========================
   GET APPOINTMENTS
========================= */

$sql = "
SELECT
    a.appointment_id,
    a.user_id,
    a.beautician_id,
    a.service_id,
    a.salon_id,
    a.appointment_date,
    a.appointment_time,
    a.booking_status,

    u.full_name AS customer_name,

    s.service_name,
    s.price,

    b.beautician_name,

    sa.salon_name,

    p.payment_status

FROM appointments a

LEFT JOIN users u
    ON a.user_id = u.user_id

LEFT JOIN services s
    ON a.service_id = s.service_id

LEFT JOIN beauticians b
    ON a.beautician_id = b.beautician_id

LEFT JOIN salons sa
    ON a.salon_id = sa.salon_id

LEFT JOIN payments p
    ON a.appointment_id = p.appointment_id

ORDER BY a.appointment_id ASC
";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>BeautyHub | Manage Appointments</title>

<link rel="stylesheet"
      href="css/admin_appointments.css">

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>


<body>

<!-- ================= HEADER ================= -->

<header>

    <div class="container navbar">

        <div class="logo">

            <img src="images/logo.png"
                 alt="BeautyHub Logo">

            <h2>Beauty Hub</h2>

        </div>


        <div class="admin-profile">

            <div class="admin-avatar">

                <i class="fa-solid fa-user-shield"></i>

            </div>


            <div class="admin-info">

                <span>Administrator</span>

                <small>

                    <?php

                    echo htmlspecialchars(
                        $_SESSION['admin_email'] ?? ''
                    );

                    ?>

                </small>

            </div>

        </div>

    </div>

</header>

<!-- ================= PAGE LAYOUT ================= -->

<div class="admin-layout">


  <!-- ================= SIDEBAR ================= -->

<aside class="sidebar">

    <div class="sidebar-title">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Admin Panel</span>
    </div>

    <nav class="sidebar-menu">

        <!-- Dashboard -->
        <a href="admin_dashboard.php">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <!-- Appointments -->
        <a href="admin_appointments.php" class="active">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Appointments</span>
        </a>

        <!-- Users -->
        <a href="admin_users.php">
            <i class="fa-solid fa-users"></i>
            <span>Users</span>
        </a>

        <!-- Beauticians -->
        <a href="admin_beauticians.php">
            <i class="fa-solid fa-user-tie"></i>
            <span>Beauticians</span>
        </a>

        <!-- Services -->
        <a href="admin_services.php">
            <i class="fa-solid fa-scissors"></i>
            <span>Services</span>
        </a>

        <!-- Reviews -->
        <a href="admin_reviews.php">
            <i class="fa-solid fa-star"></i>
            <span>Reviews</span>
        </a>

        <!-- Payments -->
        <a href="admin_payments.php">
            <i class="fa-solid fa-credit-card"></i>
            <span>Payments</span>
        </a>

        <!-- Divider -->
        <div class="menu-divider"></div>

        <!-- Logout -->
       <a href="admin_logout.php" class="logout-link">
    <i class="fa-solid fa-right-from-bracket"></i>
    <span>Logout</span>
</a>
    </nav>

</aside>


<!-- =========================
     PAGE
========================= -->

<main class="page-container">


    <div class="page-heading">

        <div>

            <h1>
                Manage Appointments
            </h1>

            <p>
                View and manage all BeautyHub appointments
            </p>

        </div>


        

    </div>



    <!-- SUCCESS MESSAGE -->

    <?php if (isset($_GET['updated'])) { ?>

        <div class="success-message">

            <i class="fa-solid fa-circle-check"></i>

            Appointment status updated successfully.

        </div>

    <?php } ?>


    <!-- ERROR MESSAGE -->

    <?php if (isset($_GET['error'])) { ?>

        <div class="error-message">

            <i class="fa-solid fa-circle-exclamation"></i>

            Unable to update appointment status.

        </div>

    <?php } ?>



    <!-- =========================
         APPOINTMENT TABLE
    ========================= -->

    <div class="appointment-card">


        <div class="card-header">

            <div>

                <h2>
                    Appointment List
                </h2>

                <p>
                    Manage booking status and review information
                </p>

            </div>

        </div>



        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Customer</th>

                        <th>Service</th>

                        <th>Beautician</th>

                        <th>Date & Time</th>

                        <th>Payment</th>

                        <th>Booking Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                if ($result && mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

                        $status =
                            $row['booking_status'] ?? 'Confirmed';

                        $payment =
                            $row['payment_status'] ?? 'Pending';

                ?>

                    <tr>

                        <!-- ID -->

                        <td>

                            <span class="appointment-id">

                                #<?php
                                echo e($row['appointment_id']);
                                ?>

                            </span>

                        </td>


                        <!-- CUSTOMER -->

                        <td>

                            <div class="customer">

                                <div class="customer-icon">

                                    <i class="fa-solid fa-user"></i>

                                </div>

                                <div>

                                    <strong>

                                        <?php
                                        echo e(
                                            $row['customer_name']
                                            ?? 'Unknown'
                                        );
                                        ?>

                                    </strong>

                                    <small>

                                        Appointment #<?php
                                        echo e(
                                            $row['appointment_id']
                                        );
                                        ?>

                                    </small>

                                </div>

                            </div>

                        </td>


                        <!-- SERVICE -->

                        <td>

                            <strong>

                                <?php
                                echo e(
                                    $row['service_name']
                                    ?? 'Service'
                                );
                                ?>

                            </strong>

                            <small>

                                ₹<?php
                                echo number_format(
                                    (float)($row['price'] ?? 0),
                                    2
                                );
                                ?>

                            </small>

                        </td>


                        <!-- BEAUTICIAN -->

                        <td>

                            <div class="beautician-name">

                                <i class="fa-solid fa-user-tie"></i>

                                <?php
                                echo e(
                                    $row['beautician_name']
                                    ?? 'Not assigned'
                                );
                                ?>

                            </div>

                        </td>


                        <!-- DATE TIME -->

                        <td>

                            <div class="date-time">

                                <strong>

                                    <?php

                                    if (!empty(
                                        $row['appointment_date']
                                    )) {

                                        echo date(
                                            "d M Y",
                                            strtotime(
                                                $row['appointment_date']
                                            )
                                        );

                                    } else {

                                        echo "N/A";
                                    }

                                    ?>

                                </strong>

                                <small>

                                    <?php
                                    echo !empty(
                                        $row['appointment_time']
                                    )
                                    ?
                                    date(
                                        "h:i A",
                                        strtotime(
                                            $row['appointment_time']
                                        )
                                    )
                                    :
                                    "N/A";
                                    ?>

                                </small>

                            </div>

                        </td>


                        <!-- PAYMENT -->

                        <td>

                            <?php

                            if (
                                strtolower($payment)
                                === 'paid'
                            ) {

                            ?>

                                <span class="payment paid">

                                    <i class="fa-solid fa-circle-check"></i>

                                    Paid

                                </span>

                            <?php

                            } else {

                            ?>

                                <span class="payment pending">

                                    <i class="fa-solid fa-clock"></i>

                                    <?php echo e($payment); ?>

                                </span>

                            <?php } ?>

                        </td>


                        <!-- BOOKING STATUS -->

                        <td>

                            <?php

                            $status_class =
                                strtolower(
                                    $status
                                );

                            ?>

                            <span class="status
                                <?php echo e(
                                    $status_class
                                ); ?>">

                                <?php
                                echo e($status);
                                ?>

                            </span>

                        </td>


                        <!-- ACTION -->

                        <td>

                            <div class="action-area">


                                <?php if (
                                    $status === 'Confirmed'
                                ) { ?>


                                    <!-- COMPLETE -->

                                    <form
                                        method="POST"
                                        class="status-form"
                                    >

                                        <input
                                            type="hidden"
                                            name="appointment_id"
                                            value="<?php
                                            echo e(
                                                $row[
                                                    'appointment_id'
                                                ]
                                            );
                                            ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="booking_status"
                                            value="Completed"
                                        >

                                        <button
                                            type="submit"
                                            name="update_status"
                                            class="action-btn complete"
                                        >

                                            <i class="fa-solid fa-check"></i>

                                            Completed

                                        </button>

                                    </form>



                                    <!-- CANCEL -->

                                    <form
                                        method="POST"
                                        class="status-form"
                                        onsubmit="
                                        return confirm(
                                        'Are you sure you want to cancel this appointment?'
                                        );
                                        "
                                    >

                                        <input
                                            type="hidden"
                                            name="appointment_id"
                                            value="<?php
                                            echo e(
                                                $row[
                                                    'appointment_id'
                                                ]
                                            );
                                            ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="booking_status"
                                            value="Cancelled"
                                        >

                                        <button
                                            type="submit"
                                            name="update_status"
                                            class="action-btn cancel"
                                        >

                                            <i class="fa-solid fa-xmark"></i>

                                            Cancel

                                        </button>

                                    </form>


                                <?php } ?>


                                <?php if (
                                    $status === 'Completed'
                                ) { ?>

                                    <a
                                        href="reviews.php?appointment_id=<?php
                                        echo e(
                                            $row[
                                                'appointment_id'
                                            ]
                                        );
                                        ?>"
                                        class="action-btn review"
                                    >

                                        <i class="fa-solid fa-star"></i>

                                        Review

                                    </a>

                                <?php } ?>


                                <?php if (
                                    $status === 'Cancelled'
                                ) { ?>

                                    <span class="cancelled-label">

                                        <i class="fa-solid fa-ban"></i>

                                        Cancelled

                                    </span>

                                <?php } ?>


                            </div>

                        </td>

                    </tr>


                <?php

                    }

                } else {

                ?>

                    <tr>

                        <td
                            colspan="8"
                            class="no-data"
                        >

                            <i class="fa-regular fa-calendar-xmark"></i>

                            <h3>
                                No appointments found
                            </h3>

                            <p>
                                There are no appointments to display.
                            </p>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</main>



<!-- FOOTER -->

<footer>

    <p>

        © 2026
        <span>BeautyHub</span>.
        All Rights Reserved.

    </p>

</footer>


</body>

</html>