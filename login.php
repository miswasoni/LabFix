<?php

session_start();

include "config/db.php";

$error = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Store user information in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        // Redirect to dashboard
        header("Location: index.php");
        exit();

    } else {

        $error = "Invalid email or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - LabFix</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center"
         style="min-height: 100vh;">

        <div class="col-md-5 col-lg-4">

            <div class="card shadow border-0">

                <div class="card-body p-4">

                    <!-- Logo / Title -->

                    <div class="text-center mb-4">

                        <i class="bi bi-pc-display fs-1 text-primary"></i>

                        <h2 class="mt-2">
                            LabFix
                        </h2>

                        <p class="text-muted">
                            Computer Lab Issue Management
                        </p>

                    </div>


                    <!-- Error Message -->

                    <?php if ($error != "") { ?>

                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle"></i>
                            <?php echo $error; ?>
                        </div>

                    <?php } ?>


                    <!-- Login Form -->

                    <form method="POST">

                        <!-- Email -->

                        <div class="mb-3">

                            <label class="form-label">
                                Email Address
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="Enter your email"
                                       required>

                            </div>

                        </div>


                        <!-- Password -->

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Enter your password"
                                       required>

                            </div>

                        </div>


                        <!-- Login Button -->

                        <div class="d-grid">

                            <button type="submit"
                                    name="login"
                                    class="btn btn-primary">

                                <i class="bi bi-box-arrow-in-right"></i>
                                Login

                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <p class="text-center text-muted mt-3">
                © 2026 LabFix
            </p>

        </div>

    </div>

</div>

</body>

</html>