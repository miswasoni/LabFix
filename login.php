<?php

require_once "config/auth.php";
start_app_session();

if (in_array($_SESSION['user_role'] ?? '', ['Admin', 'Student'], true)) {
    redirect_user_home();
}

require_once "config/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = "Your session expired. Please try again.";
    } else {
        $email = trim(posted_string('email'));
        $password = posted_string('password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $error = "Invalid email or password.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1"
            );

            if (!$stmt) {
                error_log("LabFix login query preparation failed: " . mysqli_error($conn));
                $error = "Login is temporarily unavailable. Please try again.";
            } else {
                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $user = mysqli_fetch_assoc($result);
                mysqli_stmt_close($stmt);

                $validPassword = false;
                $needsRehash = false;

                if ($user) {
                    $storedPassword = $user['password'];
                    $passwordInfo = password_get_info($storedPassword);
                    $looksHashed = !empty($passwordInfo['algo']) || str_starts_with($storedPassword, '$');

                    if ($looksHashed) {
                        $validPassword = password_verify($password, $storedPassword);
                        $needsRehash = $validPassword && password_needs_rehash($storedPassword, PASSWORD_DEFAULT);
                    } else {
                        $validPassword = hash_equals($storedPassword, $password);
                        $needsRehash = $validPassword;
                    }
                }

                if ($validPassword && in_array($user['role'], ['Admin', 'Student'], true)) {
                    if ($needsRehash) {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $updateStmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");

                        if (!$updateStmt) {
                            error_log("LabFix password upgrade preparation failed: " . mysqli_error($conn));
                            $error = "Login is temporarily unavailable. Please try again.";
                        } else {
                            mysqli_stmt_bind_param($updateStmt, "si", $newHash, $user['id']);
                            $updated = mysqli_stmt_execute($updateStmt);
                            mysqli_stmt_close($updateStmt);

                            if (!$updated) {
                                error_log("LabFix password upgrade failed for user ID " . (int) $user['id']);
                                $error = "Login is temporarily unavailable. Please try again.";
                            }
                        }
                    }

                    if ($error === '') {
                        set_authenticated_user($user);
                        redirect_user_home();
                    }
                } elseif ($validPassword) {
                    $error = "This account does not have access to a LabFix panel.";
                } else {
                    $error = "Invalid email or password.";
                }
            }
        }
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

                    <?php if ($error !== "") { ?>

                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle"></i>
                            <?php echo e($error); ?>
                        </div>

                    <?php } ?>


                    <!-- Login Form -->

                    <form method="POST">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?php echo e(csrf_token()); ?>">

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

                    <p class="text-center mt-3 mb-0">
                        New student?
                        <a href="register.php">Create an account</a>
                    </p>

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