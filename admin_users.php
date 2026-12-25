<?php

session_start();
include("db_connect.php");

/* ================= ADMIN LOGIN CHECK ================= */

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}


/* ================= MESSAGE ================= */

$success_message = "";
$error_message = "";


/* ================= DELETE USER ================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_user'])) {

    $user_id = intval($_POST['user_id']);

    if ($user_id > 0) {

        $delete_stmt = mysqli_prepare(
            $conn,
            "DELETE FROM users WHERE user_id = ?"
        );

        mysqli_stmt_bind_param(
            $delete_stmt,
            "i",
            $user_id
        );

        if (mysqli_stmt_execute($delete_stmt)) {

            $success_message = "User deleted successfully.";

        } else {

            $error_message = "Unable to delete user.";

        }

        mysqli_stmt_close($delete_stmt);
    }
}


/* ================= UPDATE USER ================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_user'])) {

    $user_id   = intval($_POST['user_id']);
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $address   = trim($_POST['address']);

    if (
        $user_id <= 0 ||
        $full_name === "" ||
        $email === "" ||
        $phone === ""
    ) {

        $error_message = "Please fill all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error_message = "Please enter a valid email address.";

    } else {

        /* Check duplicate email */

        $check_stmt = mysqli_prepare(
            $conn,
            "SELECT user_id FROM users
             WHERE email = ? AND user_id != ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param(
            $check_stmt,
            "si",
            $email,
            $user_id
        );

        mysqli_stmt_execute($check_stmt);

        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {

            $error_message = "This email is already used by another user.";

        } else {

            /* Update user */

            $update_stmt = mysqli_prepare(
                $conn,
                "UPDATE users
                 SET full_name = ?,
                     email = ?,
                     phone = ?,
                     address = ?
                 WHERE user_id = ?"
            );

            mysqli_stmt_bind_param(
                $update_stmt,
                "ssssi",
                $full_name,
                $email,
                $phone,
                $address,
                $user_id
            );

            if (mysqli_stmt_execute($update_stmt)) {

                $success_message = "User details updated successfully.";

            } else {

                $error_message = "Unable to update user details.";

            }

            mysqli_stmt_close($update_stmt);
        }

        mysqli_stmt_close($check_stmt);
    }
}


/* ================= SEARCH ================= */

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}


/* ================= USER COUNT ================= */

$count_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

$count_data = mysqli_fetch_assoc($count_query);

$total_users = $count_data['total'];


/* ================= FETCH USERS ================= */

if ($search !== "") {

    $search_value = "%" . $search . "%";

    $user_stmt = mysqli_prepare(
        $conn,
        "SELECT
            user_id,
            full_name,
            email,
            phone,
            address,
            created_at
         FROM users
         WHERE full_name LIKE ?
            OR email LIKE ?
            OR phone LIKE ?
         ORDER BY user_id DESC"
    );

    mysqli_stmt_bind_param(
        $user_stmt,
        "sss",
        $search_value,
        $search_value,
        $search_value
    );

    mysqli_stmt_execute($user_stmt);

    $users_result = mysqli_stmt_get_result($user_stmt);

} else {

    $users_result = mysqli_query(
        $conn,
        "SELECT
            user_id,
            full_name,
            email,
            phone,
            address,
            created_at
         FROM users
         ORDER BY user_id DESC"
    );
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BeautyHub | Users</title>

    <link rel="stylesheet"
          href="css/admin_users.css">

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


            <a href="admin_dashboard.php">

                <i class="fa-solid fa-house"></i>

                <span>Dashboard</span>

            </a>


            <a href="admin_appointments.php">

                <i class="fa-solid fa-calendar-check"></i>

                <span>Appointments</span>

            </a>


            <a href="admin_users.php"
               class="active">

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



    <!-- ================= MAIN CONTENT ================= -->

    <main class="main-content">


        <!-- ================= PAGE HEADING ================= -->

        <div class="page-heading">

            <div>

                <h1>Users</h1>

                <p>
                    Manage BeautyHub registered users.
                </p>

            </div>


            <div class="user-total">

                <i class="fa-solid fa-users"></i>

                <span>
                    <?php echo $total_users; ?> Users
                </span>

            </div>

        </div>



        <!-- ================= ALERT MESSAGES ================= -->

        <?php if ($success_message !== "") { ?>

            <div class="alert success-alert">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    <?php echo htmlspecialchars($success_message); ?>
                </span>

                <button onclick="closeAlert(this)">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

        <?php } ?>


        <?php if ($error_message !== "") { ?>

            <div class="alert error-alert">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    <?php echo htmlspecialchars($error_message); ?>
                </span>

                <button onclick="closeAlert(this)">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

        <?php } ?>



        <!-- ================= USERS SECTION ================= -->

        <section class="users-section">


            <!-- SECTION HEADER -->

            <div class="section-header">

                <div>

                    <h2>Registered Users</h2>

                    <p>
                        View and manage customer accounts
                    </p>

                </div>


                <!-- ================= SEARCH ================= -->

                <form method="GET"
                      action="admin_users.php"
                      class="search-form">

                    <div class="search-box">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="search"
                            placeholder="Search users..."
                            value="<?php echo htmlspecialchars($search); ?>"
                            autocomplete="off">

                        <?php if ($search !== "") { ?>

                            <a href="admin_users.php"
                               class="clear-search">

                                <i class="fa-solid fa-xmark"></i>

                            </a>

                        <?php } ?>

                    </div>


                    <button type="submit"
                            class="search-btn">

                        Search

                    </button>

                </form>

            </div>



            <!-- ================= SEARCH RESULT ================= -->

            <?php if ($search !== "") { ?>

                <div class="search-result">

                    <i class="fa-solid fa-filter"></i>

                    Search results for:

                    <strong>
                        "<?php echo htmlspecialchars($search); ?>"
                    </strong>

                </div>

            <?php } ?>



            <!-- ================= TABLE ================= -->

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>User</th>

                            <th>Email</th>

                            <th>Phone</th>

                            <th>Address</th>

                            <th>Registered</th>

                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    if (
                        $users_result &&
                        mysqli_num_rows($users_result) > 0
                    ) {

                        while (
                            $user = mysqli_fetch_assoc($users_result)
                        ) {

                            $user_id = $user['user_id'];

                            $full_name = $user['full_name'];

                            $email = $user['email'];

                            $phone = $user['phone'];

                            $address = $user['address'] ?? '';

                            $created_at = $user['created_at'];

                            /*
                             * First letter for avatar
                             */

                            $first_letter = strtoupper(
                                substr(
                                    $full_name,
                                    0,
                                    1
                                )
                            );

                    ?>



                        <tr>


                            <!-- ID -->

                            <td class="user-id">

                                #<?php
                                echo htmlspecialchars(
                                    $user_id
                                );
                                ?>

                            </td>



                            <!-- USER -->

                            <td>

                                <div class="user-info">

                                    <div class="user-avatar">

                                        <?php
                                        echo htmlspecialchars(
                                            $first_letter
                                        );
                                        ?>

                                    </div>


                                    <div class="user-name">

                                        <strong>

                                            <?php
                                            echo htmlspecialchars(
                                                $full_name
                                            );
                                            ?>

                                        </strong>

                                        <small>
                                            BeautyHub Customer
                                        </small>

                                    </div>

                                </div>

                            </td>



                            <!-- EMAIL -->

                            <td>

                                <div class="email-cell">

                                    <i class="fa-regular fa-envelope"></i>

                                    <span>
                                        <?php
                                        echo htmlspecialchars(
                                            $email
                                        );
                                        ?>
                                    </span>

                                </div>

                            </td>



                            <!-- PHONE -->

                            <td>

                                <div class="phone-cell">

                                    <i class="fa-solid fa-phone"></i>

                                    <span>
                                        <?php
                                        echo htmlspecialchars(
                                            $phone
                                        );
                                        ?>
                                    </span>

                                </div>

                            </td>



                            <!-- ADDRESS -->

                            <td>

                                <?php if ($address !== "") { ?>

                                    <span class="address-text"
                                          title="<?php echo htmlspecialchars($address); ?>">

                                        <?php
                                        echo htmlspecialchars(
                                            $address
                                        );
                                        ?>

                                    </span>

                                <?php } else { ?>

                                    <span class="no-address">
                                        Not provided
                                    </span>

                                <?php } ?>

                            </td>



                            <!-- CREATED -->

                            <td>

                                <div class="date-cell">

                                    <i class="fa-regular fa-calendar"></i>

                                    <span>

                                        <?php

                                        echo date(
                                            "d M Y",
                                            strtotime($created_at)
                                        );

                                        ?>

                                    </span>

                                </div>

                            </td>



                            <!-- ACTIONS -->

                            <td>

                                <div class="action-buttons">


                                    <!-- EDIT -->

                                    <button
                                        type="button"
                                        class="edit-btn"
                                        title="Edit User"

                                        onclick='openEditModal(
                                            <?php echo json_encode([
                                                "user_id" => $user_id,
                                                "full_name" => $full_name,
                                                "email" => $email,
                                                "phone" => $phone,
                                                "address" => $address
                                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>
                                        )'
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                      

                                    </button>



                                    <!-- DELETE -->

                                    <form
                                        method="POST"
                                        action="admin_users.php"
                                        class="delete-form"
                                        onsubmit="return confirmDelete('<?php echo htmlspecialchars($full_name, ENT_QUOTES); ?>');"
                                    >

                                        <input
                                            type="hidden"
                                            name="user_id"
                                            value="<?php echo $user_id; ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="delete_user"
                                            class="delete-btn"
                                            title="Delete User"
                                        >

                                            <i class="fa-solid fa-trash"></i>

                                          

                                        </button>

                                    </form>


                                </div>

                            </td>


                        </tr>



                    <?php

                        }

                    } else {

                    ?>


                        <tr>

                            <td colspan="7"
                                class="no-data">

                                <div class="empty-icon">

                                    <i class="fa-solid fa-users-slash"></i>

                                </div>

                                <strong>
                                    No users found
                                </strong>

                                <span>

                                    <?php

                                    if ($search !== "") {

                                        echo "Try another search.";

                                    } else {

                                        echo "No registered users available.";

                                    }

                                    ?>

                                </span>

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



<!-- ================= EDIT USER MODAL ================= -->

<div id="editModal"
     class="modal-overlay">


    <div class="edit-modal">


        <!-- MODAL HEADER -->

        <div class="modal-header">

            <div class="modal-title">

                <div class="modal-icon">

                    <i class="fa-solid fa-user-pen"></i>

                </div>

                <div>

                    <h2>Edit User</h2>

                    <p>
                        Update customer information
                    </p>

                </div>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeEditModal()"
            >

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>



        <!-- MODAL BODY -->

        <form
            method="POST"
            action="admin_users.php"
            id="editUserForm"
        >


            <input
                type="hidden"
                name="user_id"
                id="edit_user_id"
            >


            <div class="form-grid">


                <!-- FULL NAME -->

                <div class="form-group full-width">

                    <label>

                        Full Name

                        <span>*</span>

                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-user"></i>

                        <input
                            type="text"
                            name="full_name"
                            id="edit_full_name"
                            maxlength="100"
                            required
                        >

                    </div>

                </div>



                <!-- EMAIL -->

                <div class="form-group">

                    <label>

                        Email Address

                        <span>*</span>

                    </label>

                    <div class="input-wrapper">

                        <i class="fa-regular fa-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            id="edit_email"
                            maxlength="100"
                            required
                        >

                    </div>

                </div>



                <!-- PHONE -->

                <div class="form-group">

                    <label>

                        Phone Number

                        <span>*</span>

                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-phone"></i>

                        <input
                            type="text"
                            name="phone"
                            id="edit_phone"
                            maxlength="15"
                            required
                        >

                    </div>

                </div>



                <!-- ADDRESS -->

                <div class="form-group full-width">

                    <label>
                        Address
                    </label>

                    <div class="textarea-wrapper">

                        <i class="fa-solid fa-location-dot"></i>

                        <textarea
                            name="address"
                            id="edit_address"
                            rows="4"
                        ></textarea>

                    </div>

                </div>


            </div>



            <!-- MODAL FOOTER -->

            <div class="modal-footer">

                <button
                    type="button"
                    class="cancel-btn"
                    onclick="closeEditModal()"
                >

                    Cancel

                </button>


                <button
                    type="submit"
                    name="update_user"
                    class="save-btn"
                >

                    <i class="fa-solid fa-check"></i>

                    Save Changes

                </button>

            </div>


        </form>


    </div>

</div>



<!-- ================= FOOTER ================= -->

<footer>

    <p>

        © 2026

        <span>BeautyHub</span>.

        Admin Panel.

    </p>

</footer>



<!-- ================= JAVASCRIPT ================= -->

<script>


/* ================= OPEN EDIT MODAL ================= */

function openEditModal(user) {

    document.getElementById("edit_user_id").value =
        user.user_id;

    document.getElementById("edit_full_name").value =
        user.full_name;

    document.getElementById("edit_email").value =
        user.email;

    document.getElementById("edit_phone").value =
        user.phone;

    document.getElementById("edit_address").value =
        user.address || "";


    document.getElementById("editModal").classList.add("show");

    document.body.classList.add("modal-open");


    /*
     * Focus name field
     */

    setTimeout(function () {

        document.getElementById("edit_full_name").focus();

    }, 200);

}


/* ================= CLOSE EDIT MODAL ================= */

function closeEditModal() {

    document.getElementById("editModal").classList.remove("show");

    document.body.classList.remove("modal-open");

}


/* ================= CLICK OUTSIDE MODAL ================= */

document.getElementById("editModal").addEventListener(
    "click",
    function(event) {

        if (event.target === this) {

            closeEditModal();

        }

    }
);


/* ================= ESCAPE KEY ================= */

document.addEventListener(
    "keydown",
    function(event) {

        if (event.key === "Escape") {

            closeEditModal();

        }

    }
);


/* ================= DELETE CONFIRMATION ================= */

function confirmDelete(name) {

    return confirm(
        "Are you sure you want to delete " +
        name +
        "?\n\nThis action cannot be undone."
    );

}


/* ================= CLOSE ALERT ================= */

function closeAlert(button) {

    button.parentElement.remove();

}


/* ================= AUTO HIDE ALERT ================= */

setTimeout(function () {

    const alerts = document.querySelectorAll(".alert");

    alerts.forEach(function(alert) {

        alert.style.opacity = "0";

        setTimeout(function() {

            alert.remove();

        }, 300);

    });

}, 5000);


</script>


</body>

</html>