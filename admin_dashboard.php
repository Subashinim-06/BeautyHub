<?php

session_start();
include("db_connect.php");

/* Admin login check */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}


/* Count Users */
$user_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$user_data = mysqli_fetch_assoc($user_query);
$total_users = $user_data['total'];


/* Count Appointments */
$appointment_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments");
$appointment_data = mysqli_fetch_assoc($appointment_query);
$total_appointments = $appointment_data['total'];


/* Count Beauticians */
$beautician_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM beauticians");
$beautician_data = mysqli_fetch_assoc($beautician_query);
$total_beauticians = $beautician_data['total'];


/* Count Services */
$service_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM services");
$service_data = mysqli_fetch_assoc($service_query);
$total_services = $service_data['total'];


/* Count Reviews */
$review_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM reviews");
$review_data = mysqli_fetch_assoc($review_query);
$total_reviews = $review_data['total'];


/* Count Payments */
$payment_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM payments");
$payment_data = mysqli_fetch_assoc($payment_query);
$total_payments = $payment_data['total'];


/* Recent Appointments */
$recent_query = mysqli_query(
    $conn,
    "SELECT *
     FROM appointments
     ORDER BY appointment_id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>BeautyHub | Admin Dashboard</title>

<link rel="stylesheet"
href="css/admin_dashboard.css">

<link rel="stylesheet"
href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap">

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
                    <?php echo htmlspecialchars($_SESSION['admin_email']); ?>
                </small>

            </div>

        </div>


    </div>

</header>



<!-- ================= PAGE ================= -->

<div class="admin-layout">


    <!-- SIDEBAR -->

    <aside class="sidebar">


        <div class="sidebar-title">

            <i class="fa-solid fa-shield-halved"></i>

            <span>Admin Panel</span>

        </div>


        <nav class="sidebar-menu">


            <a href="admin_dashboard.php"
               class="active">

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


            <a href="admin_payments.php">

                <i class="fa-solid fa-credit-card"></i>

                <span>Payments</span>

            </a>


            <div class="menu-divider"></div>


            <a href="admin_logout.php" class="logout-link">
    <i class="fa-solid fa-right-from-bracket"></i>
    <span>Logout</span>
</a>


        </nav>


    </aside>



    <!-- MAIN CONTENT -->

    <main class="main-content">


        <!-- PAGE TITLE -->

        <div class="page-heading">

            <div>

                <h1>Dashboard</h1>

                <p>
                    Welcome back, Administrator.
                    Here's your BeautyHub overview.
                </p>

            </div>


            

        </div>



        <!-- ================= STAT CARDS ================= -->


        <div class="stats-grid">


            <!-- USERS -->

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-users"></i>

                </div>

                <div class="stat-content">

                    <span>Total Users</span>

                    <h2>
                        <?php echo $total_users; ?>
                    </h2>

                </div>

            </div>



            <!-- APPOINTMENTS -->

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-calendar-check"></i>

                </div>

                <div class="stat-content">

                    <span>Total Appointments</span>

                    <h2>
                        <?php echo $total_appointments; ?>
                    </h2>

                </div>

            </div>



            <!-- BEAUTICIANS -->

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-user-tie"></i>

                </div>

                <div class="stat-content">

                    <span>Beauticians</span>

                    <h2>
                        <?php echo $total_beauticians; ?>
                    </h2>

                </div>

            </div>



            <!-- SERVICES -->

            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-scissors"></i>

                </div>

                <div class="stat-content">

                    <span>Services</span>

                    <h2>
                        <?php echo $total_services; ?>
                    </h2>

                </div>

            </div>


        </div>



        <!-- ================= SECONDARY STATS ================= -->


        <div class="secondary-grid">


            <div class="small-stat">

                <div class="small-icon">

                    <i class="fa-solid fa-star"></i>

                </div>

                <div>

                    <span>Total Reviews</span>

                    <strong>
                        <?php echo $total_reviews; ?>
                    </strong>

                </div>

            </div>


            <div class="small-stat">

                <div class="small-icon">

                    <i class="fa-solid fa-credit-card"></i>

                </div>

                <div>

                    <span>Total Payments</span>

                    <strong>
                        <?php echo $total_payments; ?>
                    </strong>

                </div>

            </div>


        </div>



        <!-- ================= RECENT APPOINTMENTS ================= -->


        <section class="recent-section">


            <div class="section-header">

                <div>

                    <h2>Recent Appointments</h2>

                    <p>
                        Latest appointment activity
                    </p>

                </div>


                <a href="admin_appointments.php"
                   class="view-all">

                    View All

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <div class="table-wrapper">


                <table>


                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Appointment</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (mysqli_num_rows($recent_query) > 0) {

                        while ($appointment =
                               mysqli_fetch_assoc($recent_query)) {

                    ?>


                        <tr>

                            <td>

                                #<?php
                                echo htmlspecialchars(
                                    $appointment['appointment_id']
                                );
                                ?>

                            </td>


                            <td>

                                <div class="appointment-info">

                                    <div class="appointment-icon">

                                        <i class="fa-solid fa-calendar"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            Appointment
                                        </strong>

                                        <small>
                                            <?php

                                            if (
                                                isset(
                                                    $appointment['appointment_date']
                                                )
                                            ) {

                                                echo htmlspecialchars(
                                                    $appointment[
                                                        'appointment_date'
                                                    ]
                                                );

                                            } else {

                                                echo "Booking details";

                                            }

                                            ?>
                                        </small>

                                    </div>

                                </div>

                            </td>


                            <td>

                                <?php

                                $status = "Pending";

                                if (
                                    isset(
                                        $appointment['booking_status']
                                    )
                                ) {

                                    $status =
                                        $appointment[
                                            'booking_status'
                                        ];

                                }

                                $status_class =
                                    strtolower(
                                        str_replace(
                                            ' ',
                                            '-',
                                            $status
                                        )
                                    );

                                ?>

                                <span class="status <?php
                                    echo htmlspecialchars(
                                        $status_class
                                    );
                                ?>">

                                    <?php
                                    echo htmlspecialchars($status);
                                    ?>

                                </span>

                            </td>


                        </tr>


                    <?php

                        }

                    } else {

                    ?>


                        <tr>

                            <td colspan="3"
                                class="no-data">

                                <i class="fa-regular fa-calendar-xmark"></i>

                                No appointments found.

                            </td>

                        </tr>


                    <?php

                    }

                    ?>


                    </tbody>

                </table>


            </div>


        </section>


    </main>


</div>



<!-- ================= FOOTER ================= -->

<footer>

    <p>

        © 2026
        <span>BeautyHub</span>.
        Admin Panel.

    </p>

</footer>


</body>

</html>