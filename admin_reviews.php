<?php
session_start();

/* =========================================================
   BEAUTYHUB ADMIN - MANAGE REVIEWS
========================================================= */

/* ==========================
   DATABASE CONNECTION
========================== */

$conn = new mysqli("localhost", "root", "", "beautyhub_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


/* =========================================
   SEARCH
========================================= */

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : "";


/* =========================================
   RATING FILTER
========================================= */

$rating = isset($_GET['rating'])
    ? (int)$_GET['rating']
    : 0;


/* =========================================
   BASE QUERY
========================================= */

$sql = "SELECT
            r.review_id,
            r.user_id,
            r.beautician_id,
            r.rating,
            r.review_text,
            r.review_date,
            u.full_name,
            b.beautician_name
        FROM reviews r

        INNER JOIN users u
            ON r.user_id = u.user_id

        INNER JOIN beauticians b
            ON r.beautician_id = b.beautician_id";


/* =========================================
   CONDITIONS
========================================= */

$conditions = [];
$params = [];
$types = "";


if ($search !== "") {

    $conditions[] = "
        (
            u.full_name LIKE ?
            OR b.beautician_name LIKE ?
            OR r.review_text LIKE ?
        )
    ";

    $search_value = "%" . $search . "%";

    $params[] = $search_value;
    $params[] = $search_value;
    $params[] = $search_value;

    $types .= "sss";
}


if ($rating >= 1 && $rating <= 5) {

    $conditions[] = "r.rating = ?";

    $params[] = $rating;

    $types .= "i";
}


/* =========================================
   ADD WHERE
========================================= */

if (!empty($conditions)) {

    $sql .= " WHERE " . implode(" AND ", $conditions);

}


$sql .= " ORDER BY r.review_date DESC, r.review_id DESC";


/* =========================================
   PREPARE
========================================= */

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query preparation failed: " . $conn->error);
}


if (!empty($params)) {

    $stmt->bind_param($types, ...$params);

}


$stmt->execute();

$result = $stmt->get_result();


/* =========================================
   TOTAL REVIEWS
========================================= */

$count_sql = "SELECT COUNT(*) AS total FROM reviews";

$count_result = $conn->query($count_sql);

$count_row = $count_result->fetch_assoc();

$total_reviews = $count_row['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Reviews | Beauty Hub Admin</title>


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


    <!-- REVIEW CSS -->

    <link
        rel="stylesheet"
        href="css/admin_reviews.css"
    >

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<header class="navbar">

    <!-- LOGO -->

    <div class="logo">

        <a href="admin_dashboard.php">

            <img
                src="images/logo.png"
                alt="Beauty Hub Logo"
            >

            <h2>Beauty Hub</h2>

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


        <!-- SIDEBAR MENU -->

        <nav class="sidebar-menu">


            <!-- DASHBOARD -->

            <a href="admin_dashboard.php">

                <i class="fa-solid fa-house"></i>

                <span>Dashboard</span>

            </a>


            <!-- APPOINTMENTS -->

            <a href="admin_appointments.php">

                <i class="fa-solid fa-calendar-check"></i>

                <span>Appointments</span>

            </a>


            <!-- USERS -->

            <a href="admin_users.php">

                <i class="fa-solid fa-users"></i>

                <span>Users</span>

            </a>


            <!-- BEAUTICIANS -->

            <a href="admin_beauticians.php">

                <i class="fa-solid fa-user-tie"></i>

                <span>Beauticians</span>

            </a>


            <!-- SERVICES -->

            <a href="admin_services.php">

                <i class="fa-solid fa-scissors"></i>

                <span>Services</span>

            </a>


            <!-- REVIEWS - ACTIVE -->

            <a
                href="admin_reviews.php"
                class="active"
            >

                <i class="fa-solid fa-star"></i>

                <span>Reviews</span>

            </a>


            <!-- PAYMENTS -->

            <a href="admin_payments.php">

                <i class="fa-solid fa-credit-card"></i>

                <span>Payments</span>

            </a>


            <!-- DIVIDER -->

            <div class="menu-divider"></div>


            <!-- LOGOUT -->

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
         MAIN CONTENT
    ================================================== -->

    <main class="main-content">


        <!-- PAGE HEADING -->

        <div class="page-heading">


            <div>

                <p class="small-title">
                    BEAUTY HUB ADMINISTRATION
                </p>


                <h1>
                    Reviews
                </h1>


                <p class="heading-description">
                    View and manage customer reviews for beauticians.
                </p>

            </div>



            <!-- TOTAL REVIEWS -->

            <div class="review-count">


                <div class="count-icon">

                    <i class="fa-solid fa-star"></i>

                </div>


                <div>

                    <span>
                        Total Reviews
                    </span>

                    <strong>
                        <?php echo $total_reviews; ?>
                    </strong>

                </div>


            </div>


        </div>



        <!-- FLOWER LINE -->

        <div class="flower-line">
            ✦
        </div>



        <!-- =================================================
             SEARCH + FILTER
        ================================================== -->

        <section class="filter-section">


            <form
                method="GET"
                action="admin_reviews.php"
                class="filter-form"
            >


                <!-- SEARCH -->

                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        name="search"
                        placeholder="Search user, beautician or review..."
                        value="<?php echo htmlspecialchars($search); ?>"
                    >

                </div>



                <!-- RATING -->

                <div class="rating-select">

                    <i class="fa-solid fa-star"></i>

                    <select name="rating">

                        <option value="0">
                            All Ratings
                        </option>


                        <option
                            value="5"
                            <?php echo ($rating == 5) ? "selected" : ""; ?>
                        >
                            ★★★★★ 5 Stars
                        </option>


                        <option
                            value="4"
                            <?php echo ($rating == 4) ? "selected" : ""; ?>
                        >
                            ★★★★☆ 4 Stars
                        </option>


                        <option
                            value="3"
                            <?php echo ($rating == 3) ? "selected" : ""; ?>
                        >
                            ★★★☆☆ 3 Stars
                        </option>


                        <option
                            value="2"
                            <?php echo ($rating == 2) ? "selected" : ""; ?>
                        >
                            ★★☆☆☆ 2 Stars
                        </option>


                        <option
                            value="1"
                            <?php echo ($rating == 1) ? "selected" : ""; ?>
                        >
                            ★☆☆☆☆ 1 Star
                        </option>

                    </select>

                </div>



                <!-- SEARCH BUTTON -->

                <button
                    type="submit"
                    class="search-btn"
                >

                    <i class="fa-solid fa-search"></i>

                    Search

                </button>



                <!-- CLEAR -->

                <?php if ($search !== "" || $rating > 0): ?>

                    <a
                        href="admin_reviews.php"
                        class="clear-btn"
                    >

                        <i class="fa-solid fa-xmark"></i>

                        Clear

                    </a>

                <?php endif; ?>


            </form>

        </section>



        <!-- =================================================
             REVIEWS CARD
        ================================================== -->

        <section class="reviews-card">


            <!-- CARD HEADER -->

            <div class="card-top">


                <div>

                    <h2>
                        Customer Reviews
                    </h2>

                    <p>
                        Reviews submitted by Beauty Hub users
                    </p>

                </div>


            </div>



            <!-- TABLE -->

            <div class="table-wrapper">


                <table class="reviews-table">


                    <thead>

                        <tr>

                            <th>#</th>

                            <th>User</th>

                            <th>Beautician</th>

                            <th>Rating</th>

                            <th>Review</th>

                            <th>Date</th>

                            <th>Action</th>

                        </tr>

                    </thead>



                    <tbody>


                    <?php if ($result->num_rows > 0): ?>


                        <?php $serial = 1; ?>


                        <?php while ($review = $result->fetch_assoc()): ?>


                            <tr>


                                <!-- NUMBER -->

                                <td class="serial">

                                    <?php echo $serial++; ?>

                                </td>



                                <!-- USER -->

                                <td>

                                    <div class="user-info">


                                        <div class="user-icon">

                                            <i class="fa-solid fa-user"></i>

                                        </div>


                                        <span>

                                            <?php
                                            echo htmlspecialchars(
                                                $review['full_name']
                                            );
                                            ?>

                                        </span>


                                    </div>

                                </td>



                                <!-- BEAUTICIAN -->

                                <td>

                                    <div class="beautician-info">


                                        <div class="beautician-icon">

                                            <i class="fa-solid fa-user-tie"></i>

                                        </div>


                                        <span>

                                            <?php
                                            echo htmlspecialchars(
                                                $review['beautician_name']
                                            );
                                            ?>

                                        </span>


                                    </div>

                                </td>



                                <!-- RATING -->

                                <td>


                                    <div class="rating">


                                        <div class="stars">


                                            <?php

                                            $review_rating =
                                                (int)$review['rating'];


                                            for (
                                                $i = 1;
                                                $i <= 5;
                                                $i++
                                            ):

                                            ?>


                                                <?php if ($i <= $review_rating): ?>

                                                    <i class="fa-solid fa-star"></i>

                                                <?php else: ?>

                                                    <i class="fa-regular fa-star empty-star"></i>

                                                <?php endif; ?>


                                            <?php endfor; ?>


                                        </div>


                                        <span class="rating-number">

                                            <?php echo $review_rating; ?>.0

                                        </span>


                                    </div>


                                </td>



                                <!-- REVIEW -->

                                <td>

                                    <div class="review-text">

                                        <?php
                                        echo htmlspecialchars(
                                            $review['review_text']
                                        );
                                        ?>

                                    </div>

                                </td>



                                <!-- DATE -->

                                <td>

                                    <div class="review-date">

                                        <i class="fa-regular fa-calendar"></i>

                                        <?php

                                        echo date(
                                            "d M Y",
                                            strtotime(
                                                $review['review_date']
                                            )
                                        );

                                        ?>

                                    </div>

                                </td>



                                <!-- ACTION -->

                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="delete_review.php?review_id=<?php echo $review['review_id']; ?>"
                                            class="delete-btn"
                                            title="Delete Review"
                                            onclick="return confirm('Are you sure you want to delete this review?');"
                                        >

                                            <i class="fa-solid fa-trash"></i>

                                        </a>

                                    </div>

                                </td>


                            </tr>


                        <?php endwhile; ?>


                    <?php else: ?>


                        <tr>

                            <td colspan="7">


                                <div class="no-reviews">


                                    <div class="no-review-icon">

                                        <i class="fa-regular fa-star"></i>

                                    </div>


                                    <h3>
                                        No Reviews Found
                                    </h3>


                                    <p>

                                        <?php

                                        if (
                                            $search !== ""
                                            || $rating > 0
                                        ) {

                                            echo "No reviews match your search or filter.";

                                        } else {

                                            echo "No customer reviews are available.";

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



<!-- =====================================================
     FOOTER
===================================================== -->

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