<?php

session_start();

include "db_connect.php";

/* =====================================================
   CHECK LOGIN
===================================================== */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];


/* =====================================================
   HELPER
===================================================== */

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


/* =====================================================
   GET CURRENT USER
===================================================== */

$sql = "
    SELECT
        user_id,
        full_name,
        email,
        phone,
        address,
        created_at
    FROM users
    WHERE user_id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Profile query failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {

    $stmt->close();

    session_destroy();

    header("Location: login.php");
    exit;
}

$user = $result->fetch_assoc();

$stmt->close();


/* =====================================================
   DEFAULT VALUES
===================================================== */

$full_name = $user['full_name'] ?? "";
$email     = $user['email'] ?? "";
$phone     = $user['phone'] ?? "";
$address   = $user['address'] ?? "";

$message = "";
$error = "";


/* =====================================================
   UPDATE PROFILE
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? "");
    $email     = trim($_POST['email'] ?? "");
    $phone     = trim($_POST['phone'] ?? "");
    $address   = trim($_POST['address'] ?? "");


    /* ---------- BASIC VALIDATION ---------- */

    if ($full_name === "") {

        $error = "Please enter your full name.";

    } elseif ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif ($phone === "") {

        $error = "Please enter your phone number.";

    } elseif ($address === "") {

        $error = "Please enter your address.";

    } else {


        /* =================================================
           CHECK EMAIL USED BY ANOTHER USER
        ================================================= */

        $email_check_sql = "
            SELECT user_id
            FROM users
            WHERE email = ?
            AND user_id != ?
            LIMIT 1
        ";

        $email_stmt = $conn->prepare($email_check_sql);

        if (!$email_stmt) {
            $error = "Unable to check email.";
        } else {

            $email_stmt->bind_param("si", $email, $user_id);
            $email_stmt->execute();

            $email_result = $email_stmt->get_result();

            if ($email_result->num_rows > 0) {

                $error = "This email address is already used by another account.";

            }

            $email_stmt->close();
        }


        /* =================================================
           UPDATE USER
        ================================================= */

        if ($error === "") {

            $update_sql = "
                UPDATE users
                SET
                    full_name = ?,
                    email = ?,
                    phone = ?,
                    address = ?
                WHERE user_id = ?
            ";

            $update_stmt = $conn->prepare($update_sql);

            if (!$update_stmt) {

                $error = "Unable to update profile.";

            } else {

                $update_stmt->bind_param(
                    "ssssi",
                    $full_name,
                    $email,
                    $phone,
                    $address,
                    $user_id
                );

                if ($update_stmt->execute()) {

                    $message = "Profile updated successfully.";

                } else {

                    $error = "Profile update failed.";
                }

                $update_stmt->close();
            }
        }
    }
}


/* =====================================================
   MEMBER SINCE
===================================================== */

$member_since = "-";

if (!empty($user['created_at'])) {

    $timestamp = strtotime($user['created_at']);

    if ($timestamp !== false) {
        $member_since = date("d F Y", $timestamp);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Beauty Hub | Edit Profile</title>


    <!-- GOOGLE FONTS -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <!-- EDIT PROFILE CSS -->

    <link rel="stylesheet"
          href="css/edit_profile.css">

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<header class="main-header">

    <div class="navbar">


        <!-- LOGO -->

        <a href="home.php" class="logo">

            <img
                src="images/logo.png"
                alt="Beauty Hub Logo">

            <span>Beauty Hub</span>

        </a>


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

                <li>
                    <a href="my_bookings.php">
                        My Bookings
                    </a>
                </li>

                <li>
                    <a href="profile.php"
                       class="active">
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


<!-- =====================================================
     PAGE BANNER
===================================================== -->

<section class="edit-banner">

    <div class="banner-content">

        <h1>
            <span>❧</span>
            Edit Profile
            <span>❧</span>
        </h1>

        <p>
            Update your personal information
        </p>

    </div>

</section>


<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<main class="edit-container">


    <!-- =================================================
         LEFT PROFILE CARD
    ================================================= -->

    <aside class="profile-sidebar">


        <!-- AVATAR -->

        <div class="avatar-section">

            <div class="avatar-circle">

                <img
                    src="images/default-avatar.png"
                    alt="User Avatar">

            </div>

        </div>


        <!-- USER NAME -->

        <div class="profile-name">

            <h2>
                <?php echo e($full_name); ?>
            </h2>

            <p>
                Beauty Hub User
            </p>

        </div>


        <!-- PROFILE MENU -->

        <div class="profile-menu">


            <!-- PROFILE -->

            <a
                href="profile.php"
                class="profile-menu-item">

                <i class="fa-regular fa-user"></i>

                <span>
                    Profile Information
                </span>

                <i class="fa-solid fa-chevron-right arrow"></i>

            </a>


            <!-- EDIT PROFILE -->

            <a
                href="edit_profile.php"
                class="profile-menu-item active">

                <i class="fa-solid fa-pen"></i>

                <span>
                    Edit Profile
                </span>

                <i class="fa-solid fa-chevron-right arrow"></i>

            </a>


            <!-- CHANGE PASSWORD -->

            <a
                href="change_password.php"
                class="profile-menu-item">

                <i class="fa-solid fa-lock"></i>

                <span>
                    Change Password
                </span>

                <i class="fa-solid fa-chevron-right arrow"></i>

            </a>


            <!-- LOGOUT -->

            <a
                href="logout.php"
                class="profile-menu-item logout-item">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>
                    Logout
                </span>

                <i class="fa-solid fa-chevron-right arrow"></i>

            </a>

        </div>

    </aside>



    <!-- =================================================
         EDIT FORM
    ================================================= -->

    <section class="edit-card">


        <!-- CARD HEADER -->

        <div class="edit-header">

            <div class="header-title">

                <i class="fa-solid fa-user-pen"></i>

                <h2>
                    Edit Your Information
                </h2>

            </div>

        </div>


        <!-- FORM BODY -->

        <form
            method="POST"
            action="edit_profile.php"
            class="edit-form">


            <!-- SUCCESS MESSAGE -->

            <?php if ($message !== ""): ?>

                <div class="success-message">

                    <i class="fa-solid fa-circle-check"></i>

                    <?php echo e($message); ?>

                </div>

            <?php endif; ?>


            <!-- ERROR MESSAGE -->

            <?php if ($error !== ""): ?>

                <div class="error-message">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <?php echo e($error); ?>

                </div>

            <?php endif; ?>


            <!-- FULL NAME -->

            <div class="form-group">

                <label for="full_name">

                    <i class="fa-solid fa-user"></i>

                    Full Name

                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="<?php echo e($full_name); ?>"
                    placeholder="Enter your full name"
                    required>

            </div>


            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">

                    <i class="fa-regular fa-envelope"></i>

                    Email Address

                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo e($email); ?>"
                    placeholder="Enter your email address"
                    required>

            </div>


            <!-- PHONE -->

            <div class="form-group">

                <label for="phone">

                    <i class="fa-solid fa-phone"></i>

                    Phone Number

                </label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="<?php echo e($phone); ?>"
                    placeholder="Enter your phone number"
                    required>

            </div>


            <!-- ADDRESS -->

            <div class="form-group">

                <label for="address">

                    <i class="fa-solid fa-location-dot"></i>

                    Address

                </label>

                <textarea
                    id="address"
                    name="address"
                    rows="4"
                    placeholder="Enter your address"
                    required><?php echo e($address); ?></textarea>

            </div>


            <!-- MEMBER SINCE -->

            <div class="member-info">

                <div class="member-icon">

                    <i class="fa-regular fa-calendar"></i>

                </div>

                <div>

                    <span>
                        Member Since
                    </span>

                    <strong>
                        <?php echo e($member_since); ?>
                    </strong>

                </div>

            </div>


            <!-- BUTTONS -->

            <div class="form-buttons">

                <a
                    href="profile.php"
                    class="cancel-btn">

                    <i class="fa-solid fa-xmark"></i>

                    Cancel

                </a>


                <button
                    type="submit"
                    class="save-btn">

                    <i class="fa-regular fa-floppy-disk"></i>

                    Save Changes

                </button>

            </div>

        </form>

    </section>

</main>


<!-- =====================================================
     SIMPLE FOOTER
===================================================== -->

<footer class="simple-footer">

    <div class="footer-content">

        <p>
            © 2026 Beauty Hub. All Rights Reserved.
        </p>

        <div class="footer-links">

            <a href="#">
                Privacy Policy
            </a>

            <span>|</span>

            <a href="#">
                Terms & Conditions
            </a>

        </div>

    </div>

</footer>


</body>

</html>


<?php

$conn->close();

?>