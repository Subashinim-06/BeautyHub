<?php
session_start();

/* =========================================================
   BEAUTYHUB ADMIN - MANAGE BEAUTICIANS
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


/* ==========================
   PHOTO DIRECTORY
========================== */

$photo_directory = __DIR__ . "/images/beauticians/";

if (!is_dir($photo_directory)) {
    mkdir($photo_directory, 0777, true);
}


/* =========================================================
   DELETE BEAUTICIAN
========================================================= */

if (isset($_GET['delete'])) {

    $delete_id = (int) $_GET['delete'];

    if ($delete_id > 0) {

        /*
         * IMPORTANT:
         * Common beautician photos are NOT deleted.
         * Only database record is deleted.
         */

        $delete_stmt = $conn->prepare(
            "DELETE FROM beauticians WHERE beautician_id = ?"
        );

        $delete_stmt->bind_param("i", $delete_id);

        if ($delete_stmt->execute()) {

            $success_message = "Beautician deleted successfully.";

        } else {

            $error_message = "Unable to delete beautician.";
        }

        $delete_stmt->close();
    }
}


/* =========================================================
   ADD BEAUTICIAN
========================================================= */

if (isset($_POST['add_beautician'])) {

    $salon_id = (int) $_POST['salon_id'];

    $beautician_name = trim($_POST['beautician_name']);
    $specialization = trim($_POST['specialization']);
    $experience = trim($_POST['experience']);

    $rating = (float) $_POST['rating'];

    $review_count = (int) $_POST['review_count'];

    $available_time = trim($_POST['available_time']);

    $availability = trim($_POST['availability']);
    $status = trim($_POST['status']);


    /* Validation */

    if (
        $salon_id <= 0 ||
        empty($beautician_name) ||
        empty($specialization) ||
        empty($experience)
    ) {

        $error_message = "Please fill all required fields.";

    } else {

        $insert_stmt = $conn->prepare(
            "INSERT INTO beauticians
            (
                salon_id,
                beautician_name,
                specialization,
                experience,
                rating,
                review_count,
                available_time,
                availability,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $insert_stmt->bind_param(
            "isssdisss",
            $salon_id,
            $beautician_name,
            $specialization,
            $experience,
            $rating,
            $review_count,
            $available_time,
            $availability,
            $status
        );


        if ($insert_stmt->execute()) {

            /*
             * PHOTO IS NOT UPLOADED HERE.
             *
             * The system automatically uses
             * the existing 4 common beautician photos.
             */

            $success_message =
                "Beautician added successfully.";

        } else {

            $error_message =
                "Unable to add beautician.";
        }

        $insert_stmt->close();
    }
}


/* =========================================================
   EDIT BEAUTICIAN
========================================================= */

if (isset($_POST['edit_beautician'])) {

    $beautician_id = (int) $_POST['beautician_id'];

    $salon_id = (int) $_POST['salon_id'];

    $beautician_name = trim($_POST['beautician_name']);

    $specialization = trim($_POST['specialization']);

    $experience = trim($_POST['experience']);

    $rating = (float) $_POST['rating'];

    $review_count = (int) $_POST['review_count'];

    $available_time = trim($_POST['available_time']);

    $availability = trim($_POST['availability']);

    $status = trim($_POST['status']);


    if (
        $beautician_id <= 0 ||
        $salon_id <= 0 ||
        empty($beautician_name) ||
        empty($specialization)
    ) {

        $error_message =
            "Please fill all required fields.";

    } else {

        $update_stmt = $conn->prepare(
            "UPDATE beauticians SET
                salon_id = ?,
                beautician_name = ?,
                specialization = ?,
                experience = ?,
                rating = ?,
                review_count = ?,
                available_time = ?,
                availability = ?,
                status = ?
             WHERE beautician_id = ?"
        );

        $update_stmt->bind_param(
            "isssdisssi",
            $salon_id,
            $beautician_name,
            $specialization,
            $experience,
            $rating,
            $review_count,
            $available_time,
            $availability,
            $status,
            $beautician_id
        );


        if ($update_stmt->execute()) {

            /*
             * PHOTO IS NOT UPDATED HERE.
             *
             * Common 4 beautician photos are reused
             * automatically.
             */

            $success_message =
                "Beautician details updated successfully.";

        } else {

            $error_message =
                "Unable to update beautician.";
        }

        $update_stmt->close();
    }
}


/* =========================================================
   GET SALONS
========================================================= */

$salons = [];

$salon_query = "
    SELECT salon_id, salon_name
    FROM salons
    ORDER BY salon_name ASC
";

$salon_result = $conn->query($salon_query);

if ($salon_result) {

    while ($row = $salon_result->fetch_assoc()) {
        $salons[] = $row;
    }
}


/* =========================================================
   GET BEAUTICIANS
========================================================= */

$beautician_query = "
    SELECT
        b.beautician_id,
        b.salon_id,
        b.beautician_name,
        b.specialization,
        b.experience,
        b.rating,
        b.review_count,
        b.available_time,
        b.availability,
        b.status,
        s.salon_name
    FROM beauticians b
    LEFT JOIN salons s
        ON b.salon_id = s.salon_id
    ORDER BY
        b.salon_id ASC,
        b.beautician_id ASC
";

$beautician_result =
    $conn->query($beautician_query);


/* =========================================================
   EDIT DATA
========================================================= */

$edit_beautician = null;

if (isset($_GET['edit'])) {

    $edit_id = (int) $_GET['edit'];

    if ($edit_id > 0) {

        $edit_stmt = $conn->prepare(
            "SELECT *
             FROM beauticians
             WHERE beautician_id = ?"
        );

        $edit_stmt->bind_param("i", $edit_id);

        $edit_stmt->execute();

        $edit_result =
            $edit_stmt->get_result();

        if ($edit_result->num_rows > 0) {

            $edit_beautician =
                $edit_result->fetch_assoc();
        }

        $edit_stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Beauty Hub | Manage Beauticians</title>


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


    <!-- ADMIN BEAUTICIAN CSS -->

    <link
        rel="stylesheet"
        href="css/admin_beauticians.css"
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


            <!-- ACTIVE -->

            <a
                href="admin_beauticians.php"
                class="active"
            >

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



    <!-- =================================================
         MAIN PAGE
    ================================================== -->

    <main class="page-container">


        <!-- PAGE HEADING -->

        <section class="page-heading">

            <h1>Manage Beauticians</h1>

            <p>
                Add, update and manage BeautyHub beauticians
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
             TOP ACTION
        ================================================== -->

        <div class="top-action">

            <button
                type="button"
                class="add-btn"
                onclick="openAddModal()"
            >

                <i class="fa-solid fa-plus"></i>

                Add Beautician

            </button>

        </div>



        <!-- =================================================
             BEAUTICIAN CARD
        ================================================== -->

        <section class="beautician-card">


            <!-- CARD HEADER -->

            <div class="card-header">

                <div>

                    <h2>Beautician List</h2>

                    <p>
                        Manage all registered BeautyHub beauticians
                    </p>

                </div>

            </div>



            <!-- TABLE -->

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>PHOTO</th>

                            <th>BEAUTICIAN</th>

                            <th>SALON</th>

                            <th>SPECIALIZATION</th>

                            <th>EXPERIENCE</th>

                            <th>RATING</th>

                            <th>AVAILABLE TIME</th>

                            <th>AVAILABILITY</th>

                            <th>STATUS</th>

                            <th>ACTION</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    /*
                     * Photo number for each salon.
                     *
                     * Every new salon starts again from photo 1.
                     */

                    $last_salon_id = null;

                    $photo_index = 0;


                    if (
                        $beautician_result &&
                        $beautician_result->num_rows > 0
                    ):

                        while (
                            $beautician =
                            $beautician_result->fetch_assoc()
                        ):


                            /*
                             * RESET PHOTO NUMBER
                             * WHEN NEW SALON STARTS
                             */

                            if (
                                $last_salon_id !==
                                $beautician['salon_id']
                            ) {

                                $photo_index = 0;

                                $last_salon_id =
                                    $beautician['salon_id'];
                            }


                            /*
                             * NEXT PHOTO
                             */

                            $photo_index++;


                            /*
                             * AFTER PHOTO 4,
                             * START AGAIN FROM PHOTO 1
                             */

                            if ($photo_index > 4) {

                                $photo_index = 1;
                            }


                            /*
                             * COMMON PHOTO PATH
                             */

                            $photo =
                                "images/beauticians/beautician"
                                . $photo_index
                                . ".jpg";


                            $availability =
                                strtolower(
                                    trim(
                                        $beautician['availability']
                                    )
                                );

                            $status =
                                strtolower(
                                    trim(
                                        $beautician['status']
                                    )
                                );

                    ?>

                        <tr>


                            <!-- ID -->

                            <td>

                                <span class="beautician-id">

                                    #<?php
                                    echo $beautician['beautician_id'];
                                    ?>

                                </span>

                            </td>



                            <!-- PHOTO -->

                            <td>

                                <div class="table-photo">

                                    <img
                                        src="<?php
                                        echo htmlspecialchars($photo);
                                        ?>"
                                        alt="<?php
                                        echo htmlspecialchars(
                                            $beautician['beautician_name']
                                        );
                                        ?>"
                                        onerror="
                                        this.src='images/beauticians/default.jpg';
                                        "
                                    >

                                </div>

                            </td>



                            <!-- NAME -->

                            <td>

                                <div class="name-block">

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $beautician['beautician_name']
                                        );
                                        ?>
                                    </strong>

                                    <small>
                                        ID:
                                        <?php
                                        echo $beautician['beautician_id'];
                                        ?>
                                    </small>

                                </div>

                            </td>



                            <!-- SALON -->

                            <td>

                                <span class="salon-name">

                                    <i class="fa-solid fa-store"></i>

                                    <?php

                                    echo htmlspecialchars(
                                        $beautician['salon_name']
                                        ?? 'Beauty Salon'
                                    );

                                    ?>

                                </span>

                            </td>



                            <!-- SPECIALIZATION -->

                            <td>

                                <span class="specialization">

                                    <i class="fa-solid fa-scissors"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $beautician['specialization']
                                    );
                                    ?>

                                </span>

                            </td>



                            <!-- EXPERIENCE -->

                            <td>

                                <span class="experience">

                                    <i class="fa-solid fa-briefcase"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $beautician['experience']
                                    );
                                    ?>

                                </span>

                            </td>



                            <!-- RATING -->

                            <td>

                                <div class="rating">

                                    <i class="fa-solid fa-star"></i>

                                    <strong>
                                        <?php
                                        echo htmlspecialchars(
                                            $beautician['rating']
                                        );
                                        ?>
                                    </strong>

                                    <small>
                                        (
                                        <?php
                                        echo htmlspecialchars(
                                            $beautician['review_count']
                                        );
                                        ?>
                                        )
                                    </small>

                                </div>

                            </td>



                            <!-- TIME -->

                            <td>

                                <div class="available-time">

                                    <i class="fa-regular fa-clock"></i>

                                    <span>

                                        <?php
                                        echo htmlspecialchars(
                                            $beautician['available_time']
                                        );
                                        ?>

                                    </span>

                                </div>

                            </td>



                            <!-- AVAILABILITY -->

                            <td>

                                <?php if ($availability === 'available'): ?>

                                    <span class="availability available">

                                        <i class="fa-solid fa-circle"></i>

                                        Available

                                    </span>

                                <?php else: ?>

                                    <span class="availability busy">

                                        <i class="fa-solid fa-circle"></i>

                                        Busy

                                    </span>

                                <?php endif; ?>

                            </td>



                            <!-- STATUS -->

                            <td>

                                <?php if ($status === 'active'): ?>

                                    <span class="status active-status">

                                        Active

                                    </span>

                                <?php else: ?>

                                    <span class="status inactive-status">

                                        Inactive

                                    </span>

                                <?php endif; ?>

                            </td>



                            <!-- ACTION -->

                            <td>

                                <div class="action-area">


                                    <!-- EDIT -->

                                    <a
                                        href="admin_beauticians.php?edit=<?php
                                        echo $beautician['beautician_id'];
                                        ?>"
                                        class="action-btn edit"
                                        title="Edit Beautician"
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                        

                                    </a>


                                    <!-- DELETE -->

                                    <a
                                        href="admin_beauticians.php?delete=<?php
                                        echo $beautician['beautician_id'];
                                        ?>"
                                        class="action-btn delete"
                                        title="Delete Beautician"
                                        onclick="
                                        return confirm(
                                        'Are you sure you want to delete this beautician?'
                                        );
                                        "
                                    >

                                        <i class="fa-solid fa-trash"></i>

                                        

                                    </a>


                                </div>

                            </td>

                        </tr>


                    <?php

                        endwhile;

                    else:

                    ?>

                        <tr>

                            <td
                                colspan="11"
                                class="no-data"
                            >

                                <i class="fa-solid fa-user-tie"></i>

                                <h3>
                                    No Beauticians Found
                                </h3>

                                <p>
                                    Add your first beautician to BeautyHub.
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
     ADD BEAUTICIAN MODAL
===================================================== -->

<div
    id="addModal"
    class="modal"
>

    <div class="modal-box">


        <div class="modal-header">

            <div>

                <h2>Add Beautician</h2>

                <p>
                    Add a new beautician to BeautyHub
                </p>

            </div>

            <button
                type="button"
                class="close-btn"
                onclick="closeAddModal()"
            >

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>



        <form method="POST">


            <div class="form-grid">


                <!-- SALON -->

                <div class="form-group">

                    <label>
                        Salon
                    </label>

                    <select
                        name="salon_id"
                        required
                    >

                        <option value="">
                            Select Salon
                        </option>

                        <?php foreach ($salons as $salon): ?>

                            <option
                                value="<?php
                                echo $salon['salon_id'];
                                ?>"
                            >

                                <?php
                                echo htmlspecialchars(
                                    $salon['salon_name']
                                );
                                ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>



                <!-- NAME -->

                <div class="form-group">

                    <label>
                        Beautician Name
                    </label>

                    <input
                        type="text"
                        name="beautician_name"
                        placeholder="Enter beautician name"
                        required
                    >

                </div>



                <!-- SPECIALIZATION -->

                <div class="form-group">

                    <label>
                        Specialization
                    </label>

                    <input
                        type="text"
                        name="specialization"
                        placeholder="Example: Makeup Artist"
                        required
                    >

                </div>



                <!-- EXPERIENCE -->

                <div class="form-group">

                    <label>
                        Experience
                    </label>

                    <input
                        type="text"
                        name="experience"
                        placeholder="Example: 5 Years"
                        required
                    >

                </div>



                <!-- RATING -->

                <div class="form-group">

                    <label>
                        Rating
                    </label>

                    <input
                        type="number"
                        name="rating"
                        min="0"
                        max="5"
                        step="0.1"
                        value="5.0"
                    >

                </div>



                <!-- REVIEWS -->

                <div class="form-group">

                    <label>
                        Review Count
                    </label>

                    <input
                        type="number"
                        name="review_count"
                        min="0"
                        value="0"
                    >

                </div>



                <!-- AVAILABLE TIME -->

                <div class="form-group">

                    <label>
                        Available Time
                    </label>

                    <input
                        type="text"
                        name="available_time"
                        placeholder="Example: 10:00 AM - 6:00 PM"
                    >

                </div>



                <!-- AVAILABILITY -->

                <div class="form-group">

                    <label>
                        Availability
                    </label>

                    <select name="availability">

                        <option value="Available">
                            Available
                        </option>

                        <option value="Busy">
                            Busy
                        </option>

                    </select>

                </div>



                <!-- STATUS -->

                <div class="form-group">

                    <label>
                        Status
                    </label>

                    <select name="status">

                        <option value="Active">
                            Active
                        </option>

                        <option value="Inactive">
                            Inactive
                        </option>

                    </select>

                </div>



                <!-- PHOTO INFORMATION -->

                <div class="form-group full">

                    <label>
                        Beautician Photo
                    </label>

                    <div class="current-photo">

                        <img
                            src="images/beauticians/beautician1.jpg"
                            alt="Beautician Photo"
                            onerror="
                            this.src='images/beauticians/default.jpg';
                            "
                        >

                        <span>
                            Common Beautician Photos
                        </span>

                    </div>

                    <small class="form-help">
                        BeautyHub automatically reuses the 4 common beautician photos.
                    </small>

                </div>

            </div>



            <div class="modal-actions">

                <button
                    type="button"
                    class="cancel-btn"
                    onclick="closeAddModal()"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    name="add_beautician"
                    class="save-btn"
                >

                    <i class="fa-solid fa-plus"></i>

                    Add Beautician

                </button>

            </div>

        </form>

    </div>

</div>



<!-- =====================================================
     EDIT BEAUTICIAN MODAL
===================================================== -->

<?php if ($edit_beautician): ?>

<div
    id="editModal"
    class="modal show"
>

    <div class="modal-box">


        <div class="modal-header">

            <div>

                <h2>Edit Beautician</h2>

                <p>
                    Update beautician information
                </p>

            </div>

            <a
                href="admin_beauticians.php"
                class="close-btn"
            >

                <i class="fa-solid fa-xmark"></i>

            </a>

        </div>



        <form method="POST">

            <input
                type="hidden"
                name="beautician_id"
                value="<?php
                echo $edit_beautician['beautician_id'];
                ?>"
            >


            <div class="form-grid">


                <!-- SALON -->

                <div class="form-group">

                    <label>
                        Salon
                    </label>

                    <select
                        name="salon_id"
                        required
                    >

                        <?php foreach ($salons as $salon): ?>

                            <option
                                value="<?php
                                echo $salon['salon_id'];
                                ?>"
                                <?php

                                if (
                                    $salon['salon_id']
                                    ==
                                    $edit_beautician['salon_id']
                                ) {
                                    echo "selected";
                                }

                                ?>
                            >

                                <?php
                                echo htmlspecialchars(
                                    $salon['salon_name']
                                );
                                ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>



                <!-- NAME -->

                <div class="form-group">

                    <label>
                        Beautician Name
                    </label>

                    <input
                        type="text"
                        name="beautician_name"
                        value="<?php
                        echo htmlspecialchars(
                            $edit_beautician['beautician_name']
                        );
                        ?>"
                        required
                    >

                </div>



                <!-- SPECIALIZATION -->

                <div class="form-group">

                    <label>
                        Specialization
                    </label>

                    <input
                        type="text"
                        name="specialization"
                        value="<?php
                        echo htmlspecialchars(
                            $edit_beautician['specialization']
                        );
                        ?>"
                        required
                    >

                </div>



                <!-- EXPERIENCE -->

                <div class="form-group">

                    <label>
                        Experience
                    </label>

                    <input
                        type="text"
                        name="experience"
                        value="<?php
                        echo htmlspecialchars(
                            $edit_beautician['experience']
                        );
                        ?>"
                    >

                </div>



                <!-- RATING -->

                <div class="form-group">

                    <label>
                        Rating
                    </label>

                    <input
                        type="number"
                        name="rating"
                        min="0"
                        max="5"
                        step="0.1"
                        value="<?php
                        echo htmlspecialchars(
                            $edit_beautician['rating']
                        );
                        ?>"
                    >

                </div>



                <!-- REVIEWS -->

                <div class="form-group">

                    <label>
                        Review Count
                    </label>

                    <input
                        type="number"
                        name="review_count"
                        min="0"
                        value="<?php
                        echo htmlspecialchars(
                            $edit_beautician['review_count']
                        );
                        ?>"
                    >

                </div>



                <!-- AVAILABLE TIME -->

                <div class="form-group">

                    <label>
                        Available Time
                    </label>

                    <input
                        type="text"
                        name="available_time"
                        value="<?php
                        echo htmlspecialchars(
                            $edit_beautician['available_time']
                        );
                        ?>"
                    >

                </div>



                <!-- AVAILABILITY -->

                <div class="form-group">

                    <label>
                        Availability
                    </label>

                    <select name="availability">

                        <option
                            value="Available"
                            <?php
                            if (
                                strtolower(
                                    $edit_beautician['availability']
                                )
                                ===
                                'available'
                            ) {
                                echo "selected";
                            }
                            ?>
                        >
                            Available
                        </option>

                        <option
                            value="Busy"
                            <?php
                            if (
                                strtolower(
                                    $edit_beautician['availability']
                                )
                                ===
                                'busy'
                            ) {
                                echo "selected";
                            }
                            ?>
                        >
                            Busy
                        </option>

                    </select>

                </div>



                <!-- STATUS -->

                <div class="form-group">

                    <label>
                        Status
                    </label>

                    <select name="status">

                        <option
                            value="Active"
                            <?php
                            if (
                                strtolower(
                                    $edit_beautician['status']
                                )
                                ===
                                'active'
                            ) {
                                echo "selected";
                            }
                            ?>
                        >
                            Active
                        </option>

                        <option
                            value="Inactive"
                            <?php
                            if (
                                strtolower(
                                    $edit_beautician['status']
                                )
                                ===
                                'inactive'
                            ) {
                                echo "selected";
                            }
                            ?>
                        >
                            Inactive
                        </option>

                    </select>

                </div>



                <!-- PHOTO -->

                <div class="form-group full">

                    <label>
                        Beautician Photo
                    </label>

                    <div class="current-photo">

                        <img
                            src="images/beauticians/beautician1.jpg"
                            alt="Common Beautician Photo"
                            onerror="
                            this.src='images/beauticians/default.jpg';
                            "
                        >

                        <span>
                            Common 4 Photos Automatically Used
                        </span>

                    </div>

                    <small class="form-help">
                        Photo is automatically assigned from the 4 common beautician photos.
                    </small>

                </div>

            </div>



            <div class="modal-actions">

                <a
                    href="admin_beauticians.php"
                    class="cancel-btn"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    name="edit_beautician"
                    class="save-btn"
                >

                    <i class="fa-solid fa-floppy-disk"></i>

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>

<?php endif; ?>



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



<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

function openAddModal() {

    document
        .getElementById("addModal")
        .classList.add("show");

}


function closeAddModal() {

    document
        .getElementById("addModal")
        .classList.remove("show");

}


/* Close when clicking outside */

window.onclick = function(event) {

    const modal =
        document.getElementById("addModal");

    if (event.target === modal) {

        closeAddModal();

    }

};

</script>


</body>
</html>

<?php

$conn->close();

?>