<?php
session_start();

$conn = new mysqli("localhost", "root", "", "beautyhub_db");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$service_id = isset($_GET['service_id'])
    ? (int)$_GET['service_id']
    : 0;


if ($service_id <= 0) {
    header("Location: admin_services.php");
    exit;
}


/* =========================
   UPDATE SERVICE
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $service_name = trim($_POST['service_name']);
    $category_id = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $duration = trim($_POST['duration']);
    $description = trim($_POST['description']);


    $update_sql = "UPDATE services
                   SET
                       category_id = ?,
                       service_name = ?,
                       price = ?,
                       duration = ?,
                       description = ?
                   WHERE service_id = ?";


    $update_stmt = $conn->prepare($update_sql);


    $update_stmt->bind_param(
        "isdssi",
        $category_id,
        $service_name,
        $price,
        $duration,
        $description,
        $service_id
    );


    if ($update_stmt->execute()) {

        header("Location: admin_services.php?updated=1");
        exit;

    } else {

        $error = "Unable to update service.";

    }

}


/* =========================
   GET SERVICE
========================= */

$sql = "SELECT
            s.service_id,
            s.category_id,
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
            ON sc.salon_id = sa.salon_id

        WHERE s.service_id = ?";


$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $service_id
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows === 0) {

    header("Location: admin_services.php");
    exit;

}


$service = $result->fetch_assoc();


/* =========================
   GET CATEGORIES
========================= */

$category_sql = "SELECT
                    category_id,
                    category_name,
                    salon_id
                 FROM service_categories
                 WHERE status = 'Active'
                 ORDER BY category_name ASC";


$category_result = $conn->query($category_sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Service | Beauty Hub Admin</title>


    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">


    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <link rel="stylesheet"
          href="css/admin_services.css">

</head>


<body>


<!-- HEADER -->

<header class="admin-header">

    <a href="admin_dashboard.php"
       class="brand">

        <img src="images/logo.png"
             alt="Beauty Hub Logo">

        <span>
            Beauty Hub
        </span>

    </a>


    <div class="admin-profile">

        <div class="profile-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>


        <div class="profile-text">

            <span class="admin-label">
                Administrator
            </span>

            <span class="admin-email">

                <?php

                echo isset($_SESSION['admin_email'])
                    ? htmlspecialchars($_SESSION['admin_email'])
                    : "Admin";

                ?>

            </span>

        </div>

    </div>

</header>



<div class="admin-layout">


    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="sidebar-menu">


            <a href="admin_dashboard.php">
                <i class="fa-solid fa-gauge-high"></i>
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


            <a href="admin_services.php"
               class="active">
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


            <div class="sidebar-divider"></div>


            <a href="logout.php"
               class="logout-link">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>
                    Logout
                </span>

            </a>

        </div>

    </aside>



    <!-- MAIN -->

    <main class="main-content">


        <div class="edit-page-header">

            <a href="admin_services.php"
               class="back-link">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Services

            </a>


            <p class="small-title">
                BEAUTY HUB ADMINISTRATION
            </p>


            <h1>
                Edit Service
            </h1>


            <p class="heading-description">
                Update the selected beauty service details.
            </p>

        </div>



        <?php if (isset($error)): ?>

            <div class="error-message">

                <i class="fa-solid fa-circle-exclamation"></i>

                <?php echo htmlspecialchars($error); ?>

            </div>

        <?php endif; ?>



        <!-- FORM -->

        <section class="edit-card">


            <form method="POST">


                <!-- PARLOUR -->

                <div class="form-group">

                    <label>
                        Parlour Name
                    </label>


                    <div class="readonly-field">

                        <i class="fa-solid fa-store"></i>

                        <?php

                        echo htmlspecialchars(
                            $service['salon_name']
                        );

                        ?>

                    </div>

                </div>



                <!-- CATEGORY -->

                <div class="form-group">

                    <label>
                        Category
                    </label>


                    <div class="select-wrapper">

                        <select name="category_id"
                                required>

                            <?php while ($category = $category_result->fetch_assoc()): ?>

                                <option
                                    value="<?php echo $category['category_id']; ?>"
                                    <?php

                                    if (
                                        $category['category_id']
                                        == $service['category_id']
                                    ) {
                                        echo "selected";
                                    }

                                    ?>
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $category['category_name']
                                    );

                                    ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                        <i class="fa-solid fa-chevron-down"></i>

                    </div>

                </div>



                <!-- SERVICE NAME -->

                <div class="form-group">

                    <label>
                        Service Name
                    </label>


                    <div class="input-wrapper">

                        <i class="fa-solid fa-scissors"></i>


                        <input
                            type="text"
                            name="service_name"
                            value="<?php echo htmlspecialchars($service['service_name']); ?>"
                            required
                        >

                    </div>

                </div>



                <!-- PRICE -->

                <div class="form-row">


                    <div class="form-group">

                        <label>
                            Price
                        </label>


                        <div class="input-wrapper">

                            <i class="fa-solid fa-indian-rupee-sign"></i>


                            <input
                                type="number"
                                name="price"
                                step="0.01"
                                min="0"
                                value="<?php echo htmlspecialchars($service['price']); ?>"
                                required
                            >

                        </div>

                    </div>



                    <!-- DURATION -->

                    <div class="form-group">

                        <label>
                            Duration
                        </label>


                        <div class="input-wrapper">

                            <i class="fa-regular fa-clock"></i>


                            <input
                                type="text"
                                name="duration"
                                value="<?php echo htmlspecialchars($service['duration']); ?>"
                                required
                            >

                        </div>

                    </div>


                </div>



                <!-- DESCRIPTION -->

                <div class="form-group">

                    <label>
                        Description
                    </label>


                    <textarea
                        name="description"
                        rows="5"
                        required
                    ><?php echo htmlspecialchars($service['description']); ?></textarea>

                </div>



                <!-- BUTTONS -->

                <div class="form-actions">


                    <a href="admin_services.php"
                       class="cancel-btn">

                        <i class="fa-solid fa-xmark"></i>

                        Cancel

                    </a>


                    <button type="submit"
                            class="save-btn">

                        <i class="fa-solid fa-check"></i>

                        Save Changes

                    </button>


                </div>


            </form>


        </section>


    </main>


</div>



<footer class="admin-footer">

    <p>
        © 2026 Beauty Hub. All Rights Reserved.
    </p>

</footer>


</body>
</html>