<?php
include "connection/db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($fname) && !empty($lname) && !empty($username) && !empty($password)) {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Username already exists!";
        } else {

            $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, username, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $fname, $lname, $username, $hashed);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $message = "Error: " . $stmt->error;
            }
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
    <title>Register - BFP</title>
    <link rel="icon" type="image/png" href="Images/Bureau_of_Fire_Protection.png">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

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

    .card {
        width: 100%;
        max-width: 400px;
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

    input.form-control {
        border-radius: 10px;
        padding: 12px;
        font-size: 15px;
    }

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

    @media (max-width: 576px) {

        .page {
            padding: 15px;
            align-items: center;
        }

        .card {
            max-width: 100%;
            width: 100%;
            padding: 30px 20px !important;
            /* 👈 more space */
            border-radius: 18px;
        }

        .title-main {
            font-size: 30px;
            /* bigger */
        }

        .title-sub {
            font-size: 14px;
        }

        input.form-control {
            font-size: 16px;
            /* 👈 important for mobile */
            padding: 14px;
        }

        .btn {
            font-size: 16px;
            padding: 14px;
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
                <div class="title-main text-dark">Register</div>
            </div>

            <?php if($message): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">

                <input name="fname" id="fname" class="form-control mb-2" placeholder="First Name">
                <input name="lname" id="lname" class="form-control mb-2" placeholder="Last Name">
                <input id="email" class="form-control mb-2" placeholder="Email">

                <input name="username" id="username" type="text" class="form-control mb-2" placeholder="Username">
                <input name="password" id="password" type="password" class="form-control mb-2" placeholder="Password">

                <button type="submit" class="btn btn-danger w-100" onclick="validateStep2()">Register</button>

            </form>

            <div class="mt-3">
                <small class="text-dark">Already have an account?
                    <a href="login.php" class="text-danger fw-bold">Login</a>
                </small>
            </div>

        </div>
    </div>

    <footer class="page-footer">
        BFP-HRMIS v2.0 &nbsp;|&nbsp; CONFIDENTIAL &nbsp;|&nbsp; © 2025 Bureau of Fire Protection
    </footer>

    <script>
    function validateStep2() {
        let username = document.getElementById("username");
        let password = document.getElementById("password");

        if (username.value.trim() === "") {
            username.classList.add("is-invalid");
            return;
        }

        if (password.value.trim() === "") {
            password.classList.add("is-invalid");
            return;
        }
    }

    document.querySelectorAll("input").forEach(input => {
        input.addEventListener("input", () => {
            input.classList.remove("is-invalid");
        });
    });
    </script>

</body>

</html>