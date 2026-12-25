<?php

session_start();
include("db_connect.php");

/* Admin login check */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

if ($user_id <= 0) {
    header("Location: admin_users.php");
    exit;
}

$message = "";
$message_type = "";


/* UPDATE USER */
if (isset($_POST['update_user'])) {

    $full_name = trim($_POST['full_name'] ?? "");
    $email     = trim($_POST['email'] ?? "");
    $phone     = trim($_POST['phone'] ?? "");
    $address   = trim($_POST['address'] ?? "");

    if ($full_name === "") {

        $message = "Please enter full name.";
        $message_type = "error";

    } elseif ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "error";

    } else {

        /* Check whether email already belongs to another user */
        $check_sql = "SELECT user_id
                      FROM users
                      WHERE email = ?
                      AND user_id != ?
                      LIMIT 1";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        mysqli_stmt_bind_param(
            $check_stmt,
            "si",
            $email,
            $user_id
        );

        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "This email address is already used by another user.";
            $message_type = "error";

        } else {

            $update_sql = "UPDATE users
                           SET full_name = ?,
                               email = ?,
                               phone = ?,
                               address = ?
                           WHERE user_id = ?";

            $stmt = mysqli_prepare($conn, $update_sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssi",
                $full_name,
                $email,
                $phone,
                $address,
                $user_id
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "User details updated successfully.";
                $message_type = "success";

            } else {

                $message = "Unable to update user details.";
                $message_type = "error";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check_stmt);
    }
}


/* GET USER DETAILS */
$sql = "SELECT user_id,
               full_name,
               email,
               phone,
               address,
               created_at
        FROM users
        WHERE user_id = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) !== 1) {

    mysqli_stmt_close($stmt);

    header("Location: admin_users.php");
    exit;
}

$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>BeautyHub | Edit User</title>

<link rel="stylesheet" href="css/admin_edit_user.css">

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>


<!-- HEADER -->

<header>

    <div class="container navbar">

        <div class="logo">

            <img src="images/logo.png" alt="BeautyHub Logo">

            <h2>Beauty Hub</h2>

        </div>


        <div class="admin-label">

            <i class="fa-solid fa-user-shield"></i>

            Admin Portal

        </div>

    </div>

</header>



<!-- PAGE -->

<section class="page-section">

    <div class="page-container">


        <!-- PAGE TOP -->

        <div class="page-top">

            <div>

                <p class="page-small-title">
                    User Management
                </p>

                <h1>Edit User</h1>

                <p class="page-description">
                    Update customer information in BeautyHub.
                </p>

            </div>


            <a href="admin_users.php" class="back-btn">

                <i class="fa-solid fa-arrow-left"></i>

                Back to Users

            </a>

        </div>



        <!-- MESSAGE -->

        <?php if (!empty($message)) { ?>

            <div class="message <?php echo $message_type; ?>">

                <?php if ($message_type === "success") { ?>

                    <i class="fa-solid fa-circle-check"></i>

                <?php } else { ?>

                    <i class="fa-solid fa-circle-exclamation"></i>

                <?php } ?>

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>



        <!-- EDIT CARD -->

        <div class="edit-card">


            <!-- CARD HEADER -->

            <div class="card-header">

                <div class="user-icon">

                    <i class="fa-solid fa-user"></i>

                </div>

                <div>

                    <h2>
                        Customer Information
                    </h2>

                    <p>
                        User ID #<?php echo (int)$user['user_id']; ?>
                    </p>

                </div>

            </div>



            <!-- FORM -->

            <form method="POST" action="">


                <div class="form-grid">


                    <!-- FULL NAME -->

                    <div class="form-group">

                        <label>
                            Full Name
                        </label>

                        <div class="input-box">

                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                name="full_name"
                                value="<?php echo htmlspecialchars($user['full_name']); ?>"
                                placeholder="Enter full name"
                                required
                            >

                        </div>

                    </div>



                    <!-- EMAIL -->

                    <div class="form-group">

                        <label>
                            Email Address
                        </label>

                        <div class="input-box">

                            <i class="fa-solid fa-envelope"></i>

                            <input
                                type="email"
                                name="email"
                                value="<?php echo htmlspecialchars($user['email']); ?>"
                                placeholder="Enter email address"
                                required
                            >

                        </div>

                    </div>



                    <!-- PHONE -->

                    <div class="form-group">

                        <label>
                            Phone Number
                        </label>

                        <div class="input-box">

                            <i class="fa-solid fa-phone"></i>

                            <input
                                type="tel"
                                name="phone"
                                value="<?php echo htmlspecialchars($user['phone']); ?>"
                                placeholder="Enter phone number"
                            >

                        </div>

                    </div>



                    <!-- MEMBER SINCE -->

                    <div class="form-group">

                        <label>
                            Member Since
                        </label>

                        <div class="input-box readonly-box">

                            <i class="fa-solid fa-calendar"></i>

                            <input
                                type="text"
                                value="<?php echo htmlspecialchars(date("d M Y", strtotime($user['created_at']))); ?>"
                                readonly
                            >

                        </div>

                    </div>


                </div>



                <!-- ADDRESS -->

                <div class="form-group address-group">

                    <label>
                        Address
                    </label>

                    <div class="input-box textarea-box">

                        <i class="fa-solid fa-location-dot"></i>

                        <textarea
                            name="address"
                            placeholder="Enter customer address"
                        ><?php echo htmlspecialchars($user['address']); ?></textarea>

                    </div>

                </div>



                <!-- ACTIONS -->

                <div class="form-actions">

                    <a
                        href="admin_users.php"
                        class="cancel-btn"
                    >
                        Cancel
                    </a>


                    <button
                        type="submit"
                        name="update_user"
                        class="save-btn"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Changes

                    </button>

                </div>


            </form>

        </div>

    </div>

</section>



<!-- FOOTER -->

<footer>

    <p>
        © 2026 <span>BeautyHub</span>. All Rights Reserved.
    </p>

</footer>


</body>
</html>