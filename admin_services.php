<?php
session_start();

$conn = new mysqli("localhost", "root", "", "beautyhub_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* =========================
   SEARCH
========================= */

$search = isset($_GET['search']) ? trim($_GET['search']) : "";


/* =========================
   GET SERVICES
========================= */

$sql = "SELECT
           s.service_id,
           s.service_name,
           s.price,
           s.duration,
           s.description,
           sc.category_name,
           sa.salon_name
       FROM services s
       INNER JOIN service_categories sc
           ON s.category_id = sc.category_id
       INNER JOIN salons sa
           ON sc.salon_id = sa.salon_id";


if ($search !== "") {

    $sql .= " WHERE
                s.service_name LIKE ?
                OR sc.category_name LIKE ?
                OR sa.salon_name LIKE ?
                OR s.description LIKE ?";

    $sql .= " ORDER BY s.service_id ASC";

    $stmt = $conn->prepare($sql);

    $search_value = "%" . $search . "%";

    $stmt->bind_param(
        "ssss",
        $search_value,
        $search_value,
        $search_value,
        $search_value
    );

} else {

    $sql .= " ORDER BY s.service_id ASC";

    $stmt = $conn->prepare($sql);
}

$stmt->execute();

$result = $stmt->get_result();

$total_services = $result->num_rows;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Services | Beauty Hub Admin</title>


    <!-- Google Fonts -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">


    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <!-- CSS -->

    <link rel="stylesheet"
          href="css/admin_services.css">

</head>


<body>


<!-- =================================
     HEADER
================================= -->

<header class="admin-header">

    <div class="header-left">

        <a href="admin_dashboard.php"
           class="brand">

            <img src="images/logo.png"
                 alt="Beauty Hub Logo">

            <span>Beauty Hub</span>

        </a>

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

</header>



<!-- =================================
     ADMIN LAYOUT
================================= -->

<div class="admin-layout">


    <!-- =================================
         SIDEBAR
    ================================= -->

    <aside class="sidebar">


        <!-- SIDEBAR TITLE -->

        <div class="sidebar-title">

            <i class="fa-solid fa-shield-halved"></i>

            <span>Admin Panel</span>

        </div>


        <nav class="sidebar-menu">


            <!-- DASHBOARD -->

           <a href="admin_dashboard.php">

                <i class="fa-solid fa-house"></i>

                <span>Dashboard</span>

            </a>


            <!-- APPOINTMENTS -->

            <a href="admin_appointments.php">

                <i class="fa-solid fa-calendar-check"></i>

                <span>
                    Appointments
                </span>

            </a>


            <!-- USERS -->

            <a href="admin_users.php">

                <i class="fa-solid fa-users"></i>

                <span>
                    Users
                </span>

            </a>


            <!-- BEAUTICIANS -->

            <a href="admin_beauticians.php">

                <i class="fa-solid fa-user-tie"></i>

                <span>
                    Beauticians
                </span>

            </a>


            <!-- SERVICES - ACTIVE -->

            <a href="admin_services.php"
               class="active">

                <i class="fa-solid fa-scissors"></i>

                <span>
                    Services
                </span>

            </a>


            <!-- REVIEWS -->

            <a href="admin_reviews.php">

                <i class="fa-solid fa-star"></i>

                <span>
                    Reviews
                </span>

            </a>


            <!-- PAYMENTS -->

            <a href="admin_payments.php">

                <i class="fa-solid fa-credit-card"></i>

                <span>
                    Payments
                </span>

            </a>


            <!-- DIVIDER -->

            <div class="menu-divider"></div>


            <!-- LOGOUT -->

            <a href="admin_logout.php"
               class="logout-link">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>
                    Logout
                </span>

            </a>


        </nav>

    </aside>



    <!-- =================================
         MAIN CONTENT
    ================================= -->

    <main class="main-content">


        <!-- PAGE HEADER -->

        <div class="page-heading">


            <div>

                <p class="small-title">
                    BEAUTY HUB ADMINISTRATION
                </p>


                <h1>
                    Services
                </h1>


                <p class="heading-description">
                    View and manage all beauty services offered by the parlours.
                </p>

            </div>


            <!-- TOTAL -->

            <div class="service-count">

                <div class="count-icon">

                    <i class="fa-solid fa-scissors"></i>

                </div>


                <div>

                    <span>
                        Total Services
                    </span>

                    <strong>
                        <?php echo $total_services; ?>
                    </strong>

                </div>

            </div>


        </div>



        <!-- DECORATIVE LINE -->

        <div class="flower-line">
            ✦
        </div>



        <!-- =================================
             SEARCH
        ================================= -->

        <section class="search-section">

            <form method="GET"
                  action="admin_services.php"
                  class="search-form">


                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>


                    <input
                        type="text"
                        name="search"
                        placeholder="Search service, category or parlour..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                </div>


                <button type="submit"
                        class="search-btn">

                    <i class="fa-solid fa-search"></i>

                    Search

                </button>


                <?php if ($search !== ""): ?>

                    <a href="admin_services.php"
                       class="clear-btn">

                        <i class="fa-solid fa-xmark"></i>

                        Clear

                    </a>

                <?php endif; ?>


            </form>

        </section>



        <!-- =================================
             SERVICES TABLE
        ================================= -->

        <section class="services-card">


            <div class="card-top">

                <div>

                    <h2>
                        All Services
                    </h2>

                    <p>
                        Manage services registered in Beauty Hub
                    </p>

                </div>

            </div>



            <div class="table-wrapper">


                <table class="services-table">


                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Parlour Name
                            </th>

                            <th>
                                Category
                            </th>

                            <th>
                                Service Name
                            </th>

                            <th>
                                Price
                            </th>

                            <th>
                                Duration
                            </th>

                            <th>
                                Description
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>



                    <tbody>


                    <?php if ($result->num_rows > 0): ?>


                        <?php

                        $serial = 1;

                        ?>


                        <?php while ($service = $result->fetch_assoc()): ?>


                            <tr>


                                <!-- NUMBER -->

                                <td class="serial">

                                    <?php
                                    echo $serial++;
                                    ?>

                                </td>



                                <!-- PARLOUR -->

                                <td>

                                    <div class="salon-name">


                                        <div class="salon-icon">

                                            <i class="fa-solid fa-store"></i>

                                        </div>


                                        <span>

                                            <?php

                                            echo htmlspecialchars(
                                                $service['salon_name']
                                            );

                                            ?>

                                        </span>


                                    </div>

                                </td>



                                <!-- CATEGORY -->

                                <td>

                                    <span class="category-badge">

                                        <?php

                                        echo htmlspecialchars(
                                            $service['category_name']
                                        );

                                        ?>

                                    </span>

                                </td>



                                <!-- SERVICE -->

                                <td>

                                    <div class="service-name">

                                        <i class="fa-solid fa-scissors"></i>


                                        <span>

                                            <?php

                                            echo htmlspecialchars(
                                                $service['service_name']
                                            );

                                            ?>

                                        </span>

                                    </div>

                                </td>



                                <!-- PRICE -->

                                <td>

                                    <span class="price">

                                        <i class="fa-solid fa-indian-rupee-sign"></i>

                                        <?php

                                        echo number_format(
                                            $service['price'],
                                            0
                                        );

                                        ?>

                                    </span>

                                </td>



                                <!-- DURATION -->

                                <td>

                                    <span class="duration">

                                        <i class="fa-regular fa-clock"></i>

                                        <?php

                                        echo htmlspecialchars(
                                            $service['duration']
                                        );

                                        ?>

                                    </span>

                                </td>



                                <!-- DESCRIPTION -->

                                <td class="description">

                                    <?php

                                    echo htmlspecialchars(
                                        $service['description']
                                    );

                                    ?>

                                </td>



                                <!-- ACTION -->

                                <td>

                                    <div class="action-buttons">


                                        <!-- EDIT -->

                                        <a
                                            href="edit_service.php?service_id=<?php echo $service['service_id']; ?>"
                                            class="edit-btn"
                                            title="Edit Service"
                                        >

                                            <i class="fa-solid fa-pen"></i>

                                        </a>



                                        <!-- DELETE -->

                                        <a
                                            href="delete_service.php?service_id=<?php echo $service['service_id']; ?>"
                                            class="delete-btn"
                                            title="Delete Service"
                                            onclick="return confirm('Are you sure you want to delete this service?');"
                                        >

                                            <i class="fa-solid fa-trash"></i>

                                        </a>


                                    </div>

                                </td>


                            </tr>


                        <?php endwhile; ?>


                    <?php else: ?>


                        <tr>

                            <td colspan="8">


                                <div class="no-services">


                                    <div class="no-service-icon">

                                        <i class="fa-solid fa-scissors"></i>

                                    </div>


                                    <h3>
                                        No Services Found
                                    </h3>


                                    <p>

                                        <?php

                                        if ($search !== "") {

                                            echo "No services match your search.";

                                        } else {

                                            echo "No services are available.";

                                        }

                                        ?>

                                    </p>


                                </div>


                            </td>

                        </tr>


                    <?php endif; ?>


                    </tbody>


                </table>

            </div>


        </section>


    </main>


</div>



<!-- =================================
     FOOTER
================================= -->

<footer class="admin-footer">

    <p>
        © 2026 Beauty Hub. All Rights Reserved.
    </p>

</footer>


</body>

</html>



<?php

$stmt->close();
$conn->close();

?>