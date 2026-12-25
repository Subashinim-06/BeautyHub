<?php
session_start();

/* =========================================================
   BEAUTYHUB ADMIN - MANAGE PAYMENTS
   ========================================================= */


/* ==========================
   DATABASE CONNECTION
========================== */

$conn = new mysqli("localhost", "root", "", "beautyhub_db");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


/* ==========================
   MESSAGE VARIABLES
========================== */

$success_message = "";
$error_message = "";


/* =========================================================
   UPDATE PAYMENT STATUS
========================================================= */

if (isset($_POST['update_payment'])) {

    $payment_id = (int)($_POST['payment_id'] ?? 0);
    $new_status = trim($_POST['payment_status'] ?? "");

    $allowed_statuses = [
        "Pending",
        "Paid",
        "Rejected",
        "Cancelled"
    ];

    if (
        $payment_id <= 0 ||
        !in_array($new_status, $allowed_statuses, true)
    ) {

        $error_message = "Invalid payment status.";

    } else {

        /*
         * Get appointment ID
         */
        $get_stmt = $conn->prepare(
            "SELECT appointment_id
             FROM payments
             WHERE payment_id = ?
             LIMIT 1"
        );

        $get_stmt->bind_param("i", $payment_id);
        $get_stmt->execute();

        $get_result = $get_stmt->get_result();

        if ($get_result->num_rows > 0) {

            $payment_data = $get_result->fetch_assoc();

            $appointment_id =
                (int)$payment_data['appointment_id'];

            $get_stmt->close();


            /*
             * Update payment
             */
            $payment_stmt = $conn->prepare(
                "UPDATE payments
                 SET payment_status = ?
                 WHERE payment_id = ?"
            );

            $payment_stmt->bind_param(
                "si",
                $new_status,
                $payment_id
            );

            $payment_stmt->execute();
            $payment_stmt->close();


            /*
             * Synchronize appointment status
             */
            if ($new_status === "Paid") {

                $booking_status = "Confirmed";
                $appointment_payment_status = "Paid";

            } elseif ($new_status === "Pending") {

                $booking_status = "Confirmed";
                $appointment_payment_status = "Pending";

            } elseif ($new_status === "Rejected") {

                $booking_status = "Cancelled";
                $appointment_payment_status = "Cancelled";

            } else {

                $booking_status = "Cancelled";
                $appointment_payment_status = "Cancelled";
            }


            $appointment_stmt = $conn->prepare(
                "UPDATE appointments
                 SET
                    booking_status = ?,
                    payment_status = ?
                 WHERE appointment_id = ?"
            );

            $appointment_stmt->bind_param(
                "ssi",
                $booking_status,
                $appointment_payment_status,
                $appointment_id
            );

            $appointment_stmt->execute();
            $appointment_stmt->close();


            if ($new_status === "Paid") {

                $success_message =
                    "Payment accepted successfully.";

            } elseif ($new_status === "Rejected") {

                $success_message =
                    "Payment rejected and appointment cancelled.";

            } elseif ($new_status === "Cancelled") {

                $success_message =
                    "Payment cancelled successfully.";

            } else {

                $success_message =
                    "Payment status updated successfully.";
            }

        } else {

            $get_stmt->close();

            $error_message =
                "Payment record not found.";
        }
    }
}


/* =========================================================
   ACCEPT PAYMENT
========================================================= */

if (isset($_POST['accept_payment'])) {

    $payment_id = (int)($_POST['payment_id'] ?? 0);

    if ($payment_id > 0) {

        $get_stmt = $conn->prepare(
            "SELECT appointment_id
             FROM payments
             WHERE payment_id = ?
             LIMIT 1"
        );

        $get_stmt->bind_param("i", $payment_id);
        $get_stmt->execute();

        $result = $get_stmt->get_result();

        if ($result->num_rows > 0) {

            $payment_data = $result->fetch_assoc();

            $appointment_id =
                (int)$payment_data['appointment_id'];

            $get_stmt->close();


            /* Payment -> Paid */

            $payment_status = "Paid";

            $payment_stmt = $conn->prepare(
                "UPDATE payments
                 SET payment_status = ?
                 WHERE payment_id = ?"
            );

            $payment_stmt->bind_param(
                "si",
                $payment_status,
                $payment_id
            );

            $payment_stmt->execute();
            $payment_stmt->close();


            /* Appointment -> Confirmed */

            $booking_status = "Confirmed";
            $appointment_payment_status = "Paid";

            $appointment_stmt = $conn->prepare(
                "UPDATE appointments
                 SET
                    booking_status = ?,
                    payment_status = ?
                 WHERE appointment_id = ?"
            );

            $appointment_stmt->bind_param(
                "ssi",
                $booking_status,
                $appointment_payment_status,
                $appointment_id
            );

            $appointment_stmt->execute();
            $appointment_stmt->close();


            $success_message =
                "Payment accepted successfully.";

        } else {

            $get_stmt->close();

            $error_message =
                "Payment record not found.";
        }
    }
}


/* =========================================================
   REJECT PAYMENT
========================================================= */

if (isset($_POST['reject_payment'])) {

    $payment_id = (int)($_POST['payment_id'] ?? 0);

    if ($payment_id > 0) {

        $get_stmt = $conn->prepare(
            "SELECT appointment_id
             FROM payments
             WHERE payment_id = ?
             LIMIT 1"
        );

        $get_stmt->bind_param("i", $payment_id);
        $get_stmt->execute();

        $result = $get_stmt->get_result();

        if ($result->num_rows > 0) {

            $payment_data = $result->fetch_assoc();

            $appointment_id =
                (int)$payment_data['appointment_id'];

            $get_stmt->close();


            /* Payment -> Rejected */

            $payment_status = "Rejected";

            $payment_stmt = $conn->prepare(
                "UPDATE payments
                 SET payment_status = ?
                 WHERE payment_id = ?"
            );

            $payment_stmt->bind_param(
                "si",
                $payment_status,
                $payment_id
            );

            $payment_stmt->execute();
            $payment_stmt->close();


            /* Appointment -> Cancelled */

            $booking_status = "Cancelled";
            $appointment_payment_status = "Cancelled";

            $appointment_stmt = $conn->prepare(
                "UPDATE appointments
                 SET
                    booking_status = ?,
                    payment_status = ?
                 WHERE appointment_id = ?"
            );

            $appointment_stmt->bind_param(
                "ssi",
                $booking_status,
                $appointment_payment_status,
                $appointment_id
            );

            $appointment_stmt->execute();
            $appointment_stmt->close();


            $success_message =
                "Payment rejected and appointment cancelled.";

        } else {

            $get_stmt->close();

            $error_message =
                "Payment record not found.";
        }
    }
}


/* =========================================================
   CANCEL PAYMENT
========================================================= */

if (isset($_POST['cancel_payment'])) {

    $payment_id = (int)($_POST['payment_id'] ?? 0);

    if ($payment_id > 0) {

        $get_stmt = $conn->prepare(
            "SELECT appointment_id
             FROM payments
             WHERE payment_id = ?
             LIMIT 1"
        );

        $get_stmt->bind_param("i", $payment_id);
        $get_stmt->execute();

        $result = $get_stmt->get_result();

        if ($result->num_rows > 0) {

            $payment_data = $result->fetch_assoc();

            $appointment_id =
                (int)$payment_data['appointment_id'];

            $get_stmt->close();


            $payment_status = "Cancelled";

            $payment_stmt = $conn->prepare(
                "UPDATE payments
                 SET payment_status = ?
                 WHERE payment_id = ?"
            );

            $payment_stmt->bind_param(
                "si",
                $payment_status,
                $payment_id
            );

            $payment_stmt->execute();
            $payment_stmt->close();


            $booking_status = "Cancelled";
            $appointment_payment_status = "Cancelled";

            $appointment_stmt = $conn->prepare(
                "UPDATE appointments
                 SET
                    booking_status = ?,
                    payment_status = ?
                 WHERE appointment_id = ?"
            );

            $appointment_stmt->bind_param(
                "ssi",
                $booking_status,
                $appointment_payment_status,
                $appointment_id
            );

            $appointment_stmt->execute();
            $appointment_stmt->close();


            $success_message =
                "Payment cancelled successfully.";

        } else {

            $get_stmt->close();

            $error_message =
                "Payment record not found.";
        }
    }
}


/* =========================================================
   SEARCH
========================================================= */

$search = trim($_GET['search'] ?? "");


/* =========================================================
   GET PAYMENT RECORDS
========================================================= */

$payments = [];

if ($search !== "") {

    $payment_query = "
        SELECT
            p.payment_id,
            p.appointment_id,
            p.amount,
            p.payment_method,
            p.transaction_id,
            p.payment_status,
            p.payment_date,

            a.appointment_date,
            a.appointment_time,

            u.full_name,

            s.service_name,

            b.beautician_name,

            sa.salon_name

        FROM payments p

        LEFT JOIN appointments a
            ON p.appointment_id = a.appointment_id

        LEFT JOIN users u
            ON a.user_id = u.user_id

        LEFT JOIN services s
            ON a.service_id = s.service_id

        LEFT JOIN beauticians b
            ON a.beautician_id = b.beautician_id

        LEFT JOIN salons sa
            ON a.salon_id = sa.salon_id

        WHERE
            u.full_name LIKE ?
            OR s.service_name LIKE ?
            OR p.transaction_id LIKE ?
            OR b.beautician_name LIKE ?
            OR sa.salon_name LIKE ?

        ORDER BY p.payment_id DESC
    ";

    $stmt = $conn->prepare($payment_query);

    $search_value = "%" . $search . "%";

    $stmt->bind_param(
        "sssss",
        $search_value,
        $search_value,
        $search_value,
        $search_value,
        $search_value
    );

    $stmt->execute();

    $payment_result = $stmt->get_result();

} else {

    $payment_query = "
        SELECT
            p.payment_id,
            p.appointment_id,
            p.amount,
            p.payment_method,
            p.transaction_id,
            p.payment_status,
            p.payment_date,

            a.appointment_date,
            a.appointment_time,

            u.full_name,

            s.service_name,

            b.beautician_name,

            sa.salon_name

        FROM payments p

        LEFT JOIN appointments a
            ON p.appointment_id = a.appointment_id

        LEFT JOIN users u
            ON a.user_id = u.user_id

        LEFT JOIN services s
            ON a.service_id = s.service_id

        LEFT JOIN beauticians b
            ON a.beautician_id = b.beautician_id

        LEFT JOIN salons sa
            ON a.salon_id = sa.salon_id

        ORDER BY p.payment_id DESC
    ";

    $payment_result =
        $conn->query($payment_query);
}


/* Convert result to array */

if ($payment_result) {

    while ($row = $payment_result->fetch_assoc()) {

        $payments[] = $row;
    }
}


/* ==========================
   TOTAL RECORDS
========================== */

$total_records = count($payments);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Beauty Hub | Payments</title>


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


    <!-- PAYMENT CSS -->

    <link
        rel="stylesheet"
        href="css/admin_payments.css"
    >

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<header>

    <div class="navbar">


        <!-- LOGO -->

        <div class="logo">

            <img
                src="images/logo.png"
                alt="Beauty Hub Logo"
            >

            <h2>Beauty Hub</h2>

        </div>


        <!-- ADMIN PROFILE -->

        <div class="admin-profile">

            <div class="admin-avatar">

                <i class="fa-solid fa-user-shield"></i>

            </div>

            <div class="admin-info">

                <span>Administrator</span>

                <small>admin123@gmail.com</small>

            </div>

        </div>

    </div>

</header>



<!-- =====================================================
     ADMIN LAYOUT
===================================================== -->

<div class="admin-layout">


    <!-- =================================================
         SIDEBAR
    ================================================== -->

    <aside class="sidebar">


        <!-- SIDEBAR TITLE -->

        <div class="sidebar-title">

            <i class="fa-solid fa-shield-halved"></i>

            <span>Admin Panel</span>

        </div>


        <!-- MENU -->

        <nav class="sidebar-menu">


            <a href="admin_dashboard.php">

                <i class="fa-solid fa-house"></i>

                <span>Dashboard</span>

            </a>
            <a href="admin_appointments.php">

                <i class="fa-solid fa-calendar-check"></i>

                <span>Appointments</span>

            </a>


            <a href="admin_users.php">

                <i class="fa-solid fa-users"></i>

                <span>Users</span>

            </a>


            <a href="admin_beauticians.php">

                <i class="fa-solid fa-user-tie"></i>

                <span>Beauticians</span>

            </a>


            <a href="admin_services.php">

                <i class="fa-solid fa-scissors"></i>

                <span>Services</span>

            </a>


            <a href="admin_reviews.php">

                <i class="fa-solid fa-star"></i>

                <span>Reviews</span>

            </a>


            <!-- ACTIVE -->

            <a
                href="admin_payments.php"
                class="active"
            >

                <i class="fa-solid fa-credit-card"></i>

                <span>Payments</span>

            </a>


            <div class="menu-divider"></div>


            <a
                href="admin_logout.php"
                class="logout-link"
            >

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Logout</span>

            </a>


        </nav>

    </aside>



    <!-- =================================================
         MAIN PAGE
    ================================================== -->

    <main class="page-container">


        <!-- PAGE HEADING -->

        <section class="page-heading">

            <h1>Payments</h1>

            <p>
                Manage and monitor customer payments
            </p>

        </section>



        <!-- =================================================
             MESSAGES
        ================================================== -->

        <?php if (!empty($success_message)): ?>

            <div class="success-message">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    <?php
                    echo htmlspecialchars(
                        $success_message
                    );
                    ?>
                </span>

            </div>

        <?php endif; ?>


        <?php if (!empty($error_message)): ?>

            <div class="error-message">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    <?php
                    echo htmlspecialchars(
                        $error_message
                    );
                    ?>
                </span>

            </div>

        <?php endif; ?>



        <!-- =================================================
             SEARCH CARD
        ================================================== -->

        <section class="search-card">

            <form method="GET">

                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        name="search"
                        value="<?php echo htmlspecialchars($search); ?>"
                        placeholder="Search customer, service, transaction ID..."
                    >

                </div>


                <button
                    type="submit"
                    class="search-btn"
                >

                    <i class="fa-solid fa-magnifying-glass"></i>

                    Search

                </button>


                <?php if ($search !== ""): ?>

                    <a
                        href="admin_payments.php"
                        class="clear-btn"
                    >

                        <i class="fa-solid fa-xmark"></i>

                        Clear

                    </a>

                <?php endif; ?>

            </form>

        </section>



        <!-- =================================================
             PAYMENT CARD
        ================================================== -->

        <section class="payment-card">


            <!-- CARD HEADER -->

            <div class="card-header">

                <div>

                    <h2>Payment Records</h2>

                    <p>
                        <?php
                        echo $total_records;
                        ?>
                        payment record(s)
                    </p>

                </div>

            </div>



            <!-- TABLE -->

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>CUSTOMER</th>

                            <th>SERVICE</th>

                            <th>BEAUTICIAN</th>

                            <th>SALON</th>

                            <th>DATE & TIME</th>

                            <th>AMOUNT</th>

                            <th>METHOD</th>

                            <th>TRANSACTION ID</th>

                            <th>STATUS</th>

                            <th>ACTION</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php if ($total_records > 0): ?>


                        <?php

                        $count = 1;

                        foreach ($payments as $payment):

                            $status =
                                strtolower(
                                    trim(
                                        $payment['payment_status']
                                    )
                                );

                            $method =
                                strtolower(
                                    trim(
                                        $payment['payment_method']
                                    )
                                );

                        ?>


                            <tr>


                                <!-- NUMBER -->

                                <td>

                                    <span class="record-number">

                                        #
                                        <?php
                                        echo $count;
                                        ?>

                                    </span>

                                </td>



                                <!-- CUSTOMER -->

                                <td>

                                    <div class="customer-block">

                                        <div class="customer-avatar">

                                            <i class="fa-solid fa-user"></i>

                                        </div>

                                        <div>

                                            <strong>
                                                <?php
                                                echo htmlspecialchars(
                                                    $payment['full_name']
                                                    ?? 'Unknown'
                                                );
                                                ?>
                                            </strong>

                                            <small>
                                                Appointment #
                                                <?php
                                                echo htmlspecialchars(
                                                    $payment['appointment_id']
                                                );
                                                ?>
                                            </small>

                                        </div>

                                    </div>

                                </td>



                                <!-- SERVICE -->

                                <td>

                                    <span class="service-name">

                                        <?php
                                        echo htmlspecialchars(
                                            $payment['service_name']
                                            ?? 'Unknown Service'
                                        );
                                        ?>

                                    </span>

                                </td>



                                <!-- BEAUTICIAN -->

                                <td>

                                    <span class="beautician-name">

                                        <i class="fa-solid fa-user-tie"></i>

                                        <?php
                                        echo htmlspecialchars(
                                            $payment['beautician_name']
                                            ?? 'Unknown'
                                        );
                                        ?>

                                    </span>

                                </td>



                                <!-- SALON -->

                                <td>

                                    <span class="salon-name">

                                        <i class="fa-solid fa-store"></i>

                                        <?php
                                        echo htmlspecialchars(
                                            $payment['salon_name']
                                            ?? 'Beauty Salon'
                                        );
                                        ?>

                                    </span>

                                </td>



                                <!-- DATE & TIME -->

                                <td>

                                    <div class="date-time">

                                        <div>

                                            <i class="fa-regular fa-calendar"></i>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['appointment_date']
                                                ?? '—'
                                            );
                                            ?>

                                        </div>

                                        <div>

                                            <i class="fa-regular fa-clock"></i>

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['appointment_time']
                                                ?? '—'
                                            );
                                            ?>

                                        </div>

                                    </div>

                                </td>



                                <!-- AMOUNT -->

                                <td>

                                    <strong class="amount">

                                        ₹<?php
                                        echo number_format(
                                            (float)$payment['amount'],
                                            2
                                        );
                                        ?>

                                    </strong>

                                </td>



                                <!-- METHOD -->

                                <td>

                                    <?php if ($method === "upi"): ?>

                                        <span class="method upi">

                                            <i class="fa-solid fa-mobile-screen-button"></i>

                                            UPI

                                        </span>

                                    <?php elseif ($method === "card"): ?>

                                        <span class="method card">

                                            <i class="fa-regular fa-credit-card"></i>

                                            Card

                                        </span>

                                    <?php else: ?>

                                        <span class="method salon">

                                            <i class="fa-solid fa-store"></i>

                                            Pay at Salon

                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- TRANSACTION ID -->

                                <td>

                                    <?php if (
                                        !empty(
                                            $payment['transaction_id']
                                        )
                                    ): ?>

                                        <span class="transaction-id">

                                            <?php
                                            echo htmlspecialchars(
                                                $payment['transaction_id']
                                            );
                                            ?>

                                        </span>

                                    <?php else: ?>

                                        <span class="no-transaction">

                                            —

                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- STATUS -->

                                <td>

                                    <form
                                        method="POST"
                                        class="status-form"
                                    >

                                        <input
                                            type="hidden"
                                            name="payment_id"
                                            value="<?php
                                            echo $payment['payment_id'];
                                            ?>"
                                        >

                                        <select
                                            name="payment_status"
                                            class="status-select <?php echo $status; ?>"
                                        >

                                            <option
                                                value="Pending"
                                                <?php
                                                if ($status === "pending") {
                                                    echo "selected";
                                                }
                                                ?>
                                            >
                                                Pending
                                            </option>

                                            <option
                                                value="Paid"
                                                <?php
                                                if ($status === "paid") {
                                                    echo "selected";
                                                }
                                                ?>
                                            >
                                                Paid
                                            </option>

                                            <option
                                                value="Rejected"
                                                <?php
                                                if ($status === "rejected") {
                                                    echo "selected";
                                                }
                                                ?>
                                            >
                                                Rejected
                                            </option>

                                            <option
                                                value="Cancelled"
                                                <?php
                                                if ($status === "cancelled") {
                                                    echo "selected";
                                                }
                                                ?>
                                            >
                                                Cancelled
                                            </option>

                                        </select>


                                        <button
                                            type="submit"
                                            name="update_payment"
                                            class="status-save"
                                            title="Update Status"
                                        >

                                            <i class="fa-solid fa-check"></i>

                                        </button>

                                    </form>

                                </td>



                                <!-- ACTION -->

                                <td>

                                    <div class="action-area">


                                        <?php if ($status === "pending"): ?>


                                            <!-- ACCEPT -->

                                            <form
                                                method="POST"
                                                class="inline-form"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="payment_id"
                                                    value="<?php
                                                    echo $payment['payment_id'];
                                                    ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    name="accept_payment"
                                                    class="action-btn accept"
                                                    title="Accept Payment"
                                                    onclick="return confirm('Accept this payment?');"
                                                >

                                                    <i class="fa-solid fa-check"></i>

                                                </button>

                                            </form>



                                            <!-- REJECT -->

                                            <form
                                                method="POST"
                                                class="inline-form"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="payment_id"
                                                    value="<?php
                                                    echo $payment['payment_id'];
                                                    ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    name="reject_payment"
                                                    class="action-btn reject"
                                                    title="Reject Payment"
                                                    onclick="return confirm('Reject this payment and cancel the appointment?');"
                                                >

                                                    <i class="fa-solid fa-xmark"></i>

                                                </button>

                                            </form>


                                        <?php elseif ($status === "paid"): ?>


                                            <!-- CANCEL -->

                                            <form
                                                method="POST"
                                                class="inline-form"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="payment_id"
                                                    value="<?php
                                                    echo $payment['payment_id'];
                                                    ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    name="cancel_payment"
                                                    class="action-btn cancel"
                                                    title="Cancel Payment"
                                                    onclick="return confirm('Are you sure you want to cancel this payment and appointment?');"
                                                >

                                                    <i class="fa-solid fa-xmark"></i>

                                                </button>

                                            </form>


                                        <?php elseif ($status === "rejected"): ?>


                                            <span class="cancelled-label">

                                                <i class="fa-solid fa-ban"></i>

                                                Cancelled

                                            </span>


                                        <?php elseif ($status === "cancelled"): ?>


                                            <span class="cancelled-label">

                                                <i class="fa-solid fa-ban"></i>

                                                Cancelled

                                            </span>


                                        <?php endif; ?>


                                    </div>

                                </td>


                            </tr>


                        <?php

                            $count++;

                        endforeach;

                        ?>


                    <?php else: ?>


                        <tr>

                            <td
                                colspan="11"
                                class="no-data"
                            >

                                <i class="fa-solid fa-credit-card"></i>

                                <h3>
                                    No Payment Records Found
                                </h3>

                                <p>
                                    Customer payment records will appear here.
                                </p>

                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <p>

        © 2026

        <span>BeautyHub</span>.

        Admin Panel. All Rights Reserved.

    </p>

</footer>


</body>
</html>


<?php

$conn->close();

?>