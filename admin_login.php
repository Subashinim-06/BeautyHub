<?php

session_start();
include "db_connect.php";

/* =========================
   CHECK IF ALREADY LOGGED IN
========================= */

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}


/* =========================
   LOGIN PROCESS
========================= */

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') {

        $error = "Please enter username.";

    } elseif ($password === '') {

        $error = "Please enter password.";

    } else {

        $stmt = $conn->prepare("
            SELECT admin_id, username, password, role
            FROM admin
            WHERE username = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();

            /*
             * If password column contains a password_hash()
             * generated hash, password_verify() checks it.
             */

            if (password_verify($password, $admin['password'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_role'] = $admin['role'];

                header("Location: admin_dashboard.php");
                exit;

            } else {

                $error = "Invalid username or password.";

            }

        } else {

            $error = "Invalid username or password.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BeautyHub | Admin Login</title>

    <!-- Google Font -->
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

    <!-- Admin Login CSS -->
    <link rel="stylesheet"
          href="css/admin_login.css">

</head>


<body>


<!-- =========================
        HEADER
========================= -->

<header>

    <div class="navbar">

        <div class="logo">

            <img src="images/logo.png"
                 alt="BeautyHub Logo">

            <div>

                <h2>Beauty Hub</h2>

                <p>Admin Panel</p>

            </div>

        </div>

        <a href="index.php"
           class="back-home">

            <i class="fa-solid fa-house"></i>

            Back to Website

        </a>

    </div>

</header>



<!-- =========================
        LOGIN SECTION
========================= -->

<main class="admin-login-section">

    <div class="admin-login-card">


        <!-- ADMIN ICON -->

        <div class="admin-icon">

            <i class="fa-solid fa-user-shield"></i>

        </div>


        <!-- TITLE -->

        <h1>
            Admin Login
        </h1>

        <p class="subtitle">
            Welcome to BeautyHub Administration
        </p>


        <!-- ERROR MESSAGE -->

        <?php if ($error !== ''): ?>

            <div class="error-message">

                <i class="fa-solid fa-circle-exclamation"></i>

                <?php echo htmlspecialchars($error); ?>

            </div>

        <?php endif; ?>


        <!-- LOGIN FORM -->

        <form method="POST"
              action="admin_login.php">


            <!-- USERNAME -->

            <div class="input-group">

                <label for="username">
                    Username
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-user"></i>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter admin username"
                        autocomplete="username"
                        required>

                </div>

            </div>


            <!-- PASSWORD -->

            <div class="input-group">

                <label for="password">
                    Password
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter admin password"
                        autocomplete="current-password"
                        required>

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()">

                        <i id="eye"
                           class="fa-solid fa-eye">
                        </i>

                    </button>

                </div>

            </div>


            <!-- LOGIN BUTTON -->

            <button type="submit"
                    class="login-btn">

                <span>
                    Login to Admin Panel
                </span>

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </form>


        <!-- SECURITY NOTE -->

        <div class="security-note">

            <i class="fa-solid fa-shield-halved"></i>

            <span>
                Authorized administrators only
            </span>

        </div>


        <!-- WEBSITE LINK -->

        <a href="index.php"
           class="website-link">

            <i class="fa-solid fa-arrow-left"></i>

            Return to BeautyHub

        </a>

    </div>

</main>



<!-- =========================
        FOOTER
========================= -->

<footer>

    <p>

        © 2026
        <span>BeautyHub</span>.
        All Rights Reserved.

    </p>

</footer>



<!-- =========================
        JAVASCRIPT
========================= -->

<script>

function togglePassword() {

    const password =
        document.getElementById("password");

    const eye =
        document.getElementById("eye");

    if (password.type === "password") {

        password.type = "text";

        eye.classList.remove("fa-eye");

        eye.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        eye.classList.remove("fa-eye-slash");

        eye.classList.add("fa-eye");

    }

}

</script>


</body>

</html>