<?php
session_start();
include "connection/db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {

        $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: user_dashboard.php");
            }

                exit();
        }

        } else {
            $message = "User not found!";
        }

    } else {
        $message = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Login - BFP</title>
    <link rel="icon" type="image/png" href="Images/Bureau_of_Fire_Protection.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <style>
    body {
        background: url('Images/RegLogBg.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'DM Sans', sans-serif;
    }

    body::before {
        content: '';
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
    }

    .page {
        position: relative;
        z-index: 1;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    /* ✅ SAME CARD BOTH PAGES */
    .card {
        width: 100%;
        max-width: 550px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.95);
        padding: 35px !important;
    }

    /* Titles */
    .title-main {
        font-family: "Georgia", serif;
        font-size: 32px;
        letter-spacing: 2px;
    }

    .title-sub {
        font-size: 14px;
        letter-spacing: 1px;
        color: #555;
    }

    /* Inputs */
    input.form-control {
        border-radius: 10px;
        padding: 12px;
        font-size: 15px;
    }

    /* Button */
    .btn-danger {
        background: #C0140A;
        border: none;
        padding: 12px;
        font-size: 15px;
    }

    .page-footer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;

        text-align: center;
        font-size: 12px;
        padding: 8px 10px;

        color: #ccc;
        background: rgba(0, 0, 0, 0.6);

        letter-spacing: 0.5px;

        pointer-events: none;
        /* 🔥 makes it NOT clickable */
        user-select: none;

        z-index: 2;
    }

    /* 📱 MOBILE (IDENTICAL) */
    @media (max-width: 576px) {

        .page {
            padding: 15px;
            align-items: center;
        }

        .card {
            max-width: 100%;
            width: 100%;
            padding: 30px 20px !important;
            border-radius: 18px;
        }

        .title-main {
            font-size: 30px;
        }

        .title-sub {
            font-size: 14px;
        }

        input.form-control {
            font-size: 16px;
            padding: 14px;
        }

        .btn {
            font-size: 16px;
            padding: 14px;
        }

        .input-group .btn {
            font-size: 16px;
            padding: 0 14px;
        }

        small {
            font-size: 14px;
        }

        .page-footer {
            font-size: 10px;
            padding: 6px 8px;
        }
    }
    </style>
</head>

<body>

    <div class="page">
        <div class="card shadow p-4 text-center">

            <div class="mb-3">
                <div class="title-sub">BFP Mabalacat City</div>
                <div class="title-main text-dark">Login</div>
            </div>

            <?php if($message): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">

                <input name="username" id="login-user" type="text" class="form-control mb-3" placeholder="Username">
                <div class="input-group mb-3">
                    <input name="password" id="login-pass" type="password" class="form-control" placeholder="Password">

                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()" id="toggleBtn">
                        👁
                    </button>
                </div>

                <button type="submit" class="btn btn-danger w-100">Sign In</button>

            </form>

            <div class="mt-3">
                <small class="text-dark">Don't have an account?
                    <a href="register.php" class="text-danger fw-bold">Register</a>
                </small>
            </div>

        </div>
    </div>

    <footer class="page-footer">
        BFP-HRMIS v2.0 &nbsp;|&nbsp; CONFIDENTIAL &nbsp;|&nbsp; © 2025 Bureau of Fire Protection
    </footer>

    <script>
    function validateLogin() {
        let user = document.getElementById("login-user");
        let pass = document.getElementById("login-pass");

        if (user.value.trim() === "") {
            user.classList.add("is-invalid");
            return;
        }

        if (pass.value.trim() === "") {
            pass.classList.add("is-invalid");
            return;
        }
    }

    document.querySelectorAll("input").forEach(input => {
        input.addEventListener("input", () => {
            input.classList.remove("is-invalid");
        });
    });

    function togglePassword() {
        let pass = document.getElementById("login-pass");
        let btn = document.getElementById("toggleBtn");

        if (pass.type === "password") {
            pass.type = "text";
            btn.innerHTML = "👁";
        } else {
            pass.type = "password";
            btn.innerHTML = "👁";
        }
    }
    </script>

</body>

</html>