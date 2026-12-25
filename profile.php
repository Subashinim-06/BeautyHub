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
   GET LOGGED-IN USER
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
    session_destroy();
    header("Location: login.php");
    exit;
}

$user = $result->fetch_assoc();

$stmt->close();


/* =====================================================
   HELPER
===================================================== */

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


/* =====================================================
   FORMAT MEMBER DATE
===================================================== */

$member_since = "-";

if (!empty($user['created_at'])) {

    $timestamp = strtotime($user['created_at']);

    if ($timestamp !== false) {
        $member_since = date("d F Y", $timestamp);
    }
}


/* =====================================================
   DISPLAY VALUES
===================================================== */

$full_name = !empty($user['full_name'])
    ? $user['full_name']
    : "Beauty Hub User";

$email = !empty($user['email'])
    ? $user['email']
    : "-";

$phone = !empty($user['phone'])
    ? $user['phone']
    : "-";

$address = !empty($user['address'])
    ? $user['address']
    : "Address not added";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Beauty Hub | My Profile</title>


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


    <!-- PROFILE CSS -->

    <link rel="stylesheet"
          href="css/profile.css">

</head>


<body>


<!-- =====================================================
     HEADER
===================================================== -->

<header class="main-header">

    <div class="navbar">


        <!-- LOGO -->

        <a href="home.php"
           class="logo">

            <img src="images/logo.png"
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
     PROFILE BANNER
===================================================== -->

<section class="profile-banner">

    <div class="banner-overlay">

        <div class="banner-content">

            <h1>
                <span>❧</span>
                My Profile
                <span>❧</span>
            </h1>

            <p>
                Manage your personal information and account settings
            </p>

        </div>

    </div>

</section>



<!-- =====================================================
     PROFILE MAIN
===================================================== -->

<main class="profile-container">


    <!-- =================================================
         LEFT PROFILE CARD
    ================================================= -->

    <aside class="profile-sidebar">


        <!-- AVATAR -->

        <div class="avatar-section">

    <div class="avatar-circle">

        <img src="images/default-avatar.png" alt="User Avatar">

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


        <!-- SIDEBAR MENU -->

        <div class="profile-menu">


            <!-- ACTIVE -->

            <a href="profile.php"
               class="profile-menu-item active">

                <i class="fa-regular fa-user"></i>

                <span>
                    Profile Information
                </span>

                <i class="fa-solid fa-chevron-right arrow"></i>

            </a>


            <!-- CHANGE PASSWORD -->

            <a href="change_password.php"
               class="profile-menu-item">

                <i class="fa-solid fa-lock"></i>

                <span>
                    Change Password
                </span>

                <i class="fa-solid fa-chevron-right arrow"></i>

            </a>


            <!-- LOGOUT -->

            <a href="logout.php"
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
         RIGHT PROFILE INFORMATION
    ================================================= -->

    <section class="profile-information">


        <!-- CARD HEADER -->

        <div class="information-header">

            <div class="header-title">

                <i class="fa-regular fa-user"></i>

                <h2>
                    Profile Information
                </h2>

            </div>

        </div>



        <!-- INFORMATION ROWS -->

        <div class="information-body">


            <!-- FULL NAME -->

            <div class="information-row">

                <div class="information-icon">

                    <i class="fa-solid fa-user"></i>

                </div>

                <div class="information-label">

                    Full Name

                </div>

                <div class="information-value">

                    <?php echo e($full_name); ?>

                </div>

            </div>



            <!-- EMAIL -->

            <div class="information-row">

                <div class="information-icon">

                    <i class="fa-regular fa-envelope"></i>

                </div>

                <div class="information-label">

                    Email Address

                </div>

                <div class="information-value">

                    <?php echo e($email); ?>

                </div>

            </div>



            <!-- PHONE -->

            <div class="information-row">

                <div class="information-icon">

                    <i class="fa-solid fa-phone"></i>

                </div>

                <div class="information-label">

                    Phone Number

                </div>

                <div class="information-value">

                    <?php echo e($phone); ?>

                </div>

            </div>



            <!-- ADDRESS -->

            <div class="information-row address-row">

                <div class="information-icon">

                    <i class="fa-solid fa-location-dot"></i>

                </div>

                <div class="information-label">

                    Address

                </div>

                <div class="information-value">

                    <?php echo nl2br(e($address)); ?>

                </div>

            </div>



            <!-- MEMBER SINCE -->

            <div class="information-row">

                <div class="information-icon">

                    <i class="fa-regular fa-calendar"></i>

                </div>

                <div class="information-label">

                    Member Since

                </div>

                <div class="information-value">

                    <?php echo e($member_since); ?>

                </div>

            </div>


        </div>



        <!-- EDIT BUTTON -->

        <div class="edit-section">

            <a href="edit_profile.php"
               class="edit-profile-btn">

                <i class="fa-solid fa-pen"></i>

                Edit Profile

            </a>

        </div>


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