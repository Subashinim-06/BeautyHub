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
   VARIABLES
===================================================== */

$success_message = "";
$error_message = "";


/* =====================================================
   CHANGE PASSWORD
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $current_password = $_POST['current_password'] ?? "";
    $new_password = $_POST['new_password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";


    /* ---------------------------------------------
       EMPTY CHECK
    --------------------------------------------- */

    if (
        trim($current_password) === "" ||
        trim($new_password) === "" ||
        trim($confirm_password) === ""
    ) {

        $error_message = "Please fill in all password fields.";

    }


    /* ---------------------------------------------
       NEW PASSWORD LENGTH
    --------------------------------------------- */

    elseif (strlen($new_password) < 6) {

        $error_message = "New password must contain at least 6 characters.";

    }


    /* ---------------------------------------------
       CONFIRM PASSWORD
    --------------------------------------------- */

    elseif ($new_password !== $confirm_password) {

        $error_message = "New password and confirm password do not match.";

    }


    else {

        /* -----------------------------------------
           GET CURRENT PASSWORD
        ----------------------------------------- */

        $sql = "
            SELECT password
            FROM users
            WHERE user_id = ?
            LIMIT 1
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {

            $error_message = "Something went wrong. Please try again.";

        } else {

            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows !== 1) {

                $error_message = "User account not found.";

            } else {

                $user = $result->fetch_assoc();

                $stored_password = $user['password'];
                

                /* ---------------------------------
                   VERIFY PASSWORD

                   Supports:
                   1. Existing plain-text passwords
                   2. New hashed passwords
                --------------------------------- */
                $password_correct = false;

/*
 * Check whether the stored password is already hashed
 */
$password_correct = false;

if (password_verify($current_password, $stored_password)) {

    $password_correct = true;

} elseif ($current_password === (string)$stored_password) {

    $password_correct = true;

}


             


                /* ---------------------------------
                   WRONG CURRENT PASSWORD
                --------------------------------- */

                if (!$password_correct) {

                    $error_message =
                        "Current password is incorrect.";

                }


                /* ---------------------------------
                   SAME PASSWORD CHECK
                --------------------------------- */

                elseif (
                    $current_password === $new_password
                ) {

                    $error_message =
                        "New password must be different from your current password.";

                }


                else {

                    /* -----------------------------
                       CREATE SECURE PASSWORD HASH
                    ----------------------------- */

                    $new_password_hash =
                        password_hash(
                            $new_password,
                            PASSWORD_DEFAULT
                        );


                    /* -----------------------------
                       UPDATE PASSWORD
                    ----------------------------- */

                    $update_sql = "
                        UPDATE users
                        SET password = ?
                        WHERE user_id = ?
                    ";

                    $update_stmt =
                        $conn->prepare($update_sql);


                    if (!$update_stmt) {

                        $error_message =
                            "Unable to update password.";

                    } else {

                        $update_stmt->bind_param(
                            "si",
                            $new_password_hash,
                            $user_id
                        );

                        if ($update_stmt->execute()) {

                            /*
                             * GREEN SUCCESS MESSAGE
                             */
                            $success_message =
                                "Password changed successfully!";

                            /*
                             * Clear form values
                             */
                            $_POST = [];

                        } else {

                            $error_message =
                                "Password could not be changed. Please try again.";
                        }

                        $update_stmt->close();
                    }
                }
            }

            $stmt->close();
        }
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

    <title>Beauty Hub | Change Password</title>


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


    <!-- CSS -->

    <link
        rel="stylesheet"
        href="css/change_password.css"
    >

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
                alt="Beauty Hub Logo"
            >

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
                    <a
                        href="profile.php"
                        class="active"
                    >
                        Profile
                    </a>
                </li>

                <li>
                    <a
                        href="logout.php"
                        class="logout"
                    >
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

<section class="password-banner">

    <div class="banner-content">

        <h1>
            ❧ Change Password ❧
        </h1>

        <p>
            Keep your Beauty Hub account secure
        </p>

    </div>

</section>



<!-- =====================================================
     MAIN CONTENT
===================================================== -->

<main class="password-container">


    <!-- BACK TO PROFILE -->

    <a
        href="profile.php"
        class="back-profile"
    >

        <i class="fa-solid fa-arrow-left"></i>

        Back to Profile

    </a>



    <!-- PASSWORD CARD -->

    <section class="password-card">


        <!-- CARD HEADER -->

        <div class="password-header">

            <div class="password-icon">

                <i class="fa-solid fa-lock"></i>

            </div>

            <div>

                <h2>
                    Change Password
                </h2>

                <p>
                    Update your account password
                </p>

            </div>

        </div>



        <!-- SUCCESS MESSAGE -->

        <?php if ($success_message !== ""): ?>

            <div class="message success-message">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    <?php echo e($success_message); ?>
                </span>

            </div>

        <?php endif; ?>



        <!-- ERROR MESSAGE -->

        <?php if ($error_message !== ""): ?>

            <div class="message error-message">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    <?php echo e($error_message); ?>
                </span>

            </div>

        <?php endif; ?>



        <!-- FORM -->

        <form
            method="POST"
            action=""
            autocomplete="off"
        >


            <!-- CURRENT PASSWORD -->

            <div class="form-group">

                <label for="current_password">

                    <i class="fa-solid fa-lock"></i>

                    Current Password

                </label>


                <div class="password-input">

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Enter your current password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('current_password', this)"
                    >

                        <i class="fa-regular fa-eye"></i>

                    </button>

                </div>

            </div>



            <!-- NEW PASSWORD -->

            <div class="form-group">

                <label for="new_password">

                    <i class="fa-solid fa-key"></i>

                    New Password

                </label>


                <div class="password-input">

                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        placeholder="Enter your new password"
                        minlength="6"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('new_password', this)"
                    >

                        <i class="fa-regular fa-eye"></i>

                    </button>

                </div>

                <small>
                    Password must contain at least 6 characters.
                </small>

            </div>



            <!-- CONFIRM PASSWORD -->

            <div class="form-group">

                <label for="confirm_password">

                    <i class="fa-solid fa-shield-halved"></i>

                    Confirm New Password

                </label>


                <div class="password-input">

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Re-enter your new password"
                        minlength="6"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('confirm_password', this)"
                    >

                        <i class="fa-regular fa-eye"></i>

                    </button>

                </div>

            </div>



            <!-- BUTTON -->

            <button
                type="submit"
                class="change-password-btn"
            >

                <i class="fa-solid fa-check"></i>

                Change Password

            </button>


        </form>



        <!-- SECURITY NOTE -->

        <div class="security-note">

            <i class="fa-solid fa-shield-halved"></i>

            <div>

                <strong>
                    Keep your account secure
                </strong>

                <p>
                    Never share your password with anyone.
                </p>

            </div>

        </div>


    </section>

</main>



<!-- =====================================================
     SIMPLE FOOTER
===================================================== -->

<footer class="simple-footer">

    <p>
        © 2026 Beauty Hub. All Rights Reserved.
    </p>

</footer>



<!-- =====================================================
     PASSWORD SHOW / HIDE
===================================================== -->

<script>

function togglePassword(inputId, button) {

    const input =
        document.getElementById(inputId);

    const icon =
        button.querySelector("i");


    if (input.type === "password") {

        input.type = "text";

        icon.classList.remove(
            "fa-eye"
        );

        icon.classList.add(
            "fa-eye-slash"
        );

    } else {

        input.type = "password";

        icon.classList.remove(
            "fa-eye-slash"
        );

        icon.classList.add(
            "fa-eye"
        );
    }
}

</script>


</body>

</html>


<?php

$conn->close();

?>