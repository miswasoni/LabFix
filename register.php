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
        $name = trim(posted_string('name'));
        $email = strtolower(trim(posted_string('email')));
        $password = posted_string('password');

        if ($name === '' || mb_strlen($name, 'UTF-8') > 10) {
            $error = "Enter a name of up to 10 characters.";
        } elseif (
            !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 100
        ) {
            $error = "Enter a valid email address of up to 100 characters.";
        } elseif (strlen($password) < 8 || strlen($password) > 72) {
            $error = "Your password must be between 8 and 72 characters.";
        } else {
            $checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");

            if (!$checkStmt) {
                error_log("LabFix registration check preparation failed: " . mysqli_error($conn));
                $error = "Registration is temporarily unavailable. Please try again.";
            } else {
                mysqli_stmt_bind_param($checkStmt, "s", $email);
                mysqli_stmt_execute($checkStmt);
                $existingUser = mysqli_stmt_get_result($checkStmt);
                $emailExists = mysqli_num_rows($existingUser) > 0;
                mysqli_stmt_close($checkStmt);

                if ($emailExists) {
                    $error = "An account with that email address already exists.";
                } else {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    $insertStmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'Student')"
                    );

                    if (!$insertStmt) {
                        error_log("LabFix registration insert preparation failed: " . mysqli_error($conn));
                        $error = "Registration is temporarily unavailable. Please try again.";
                    } else {
                        mysqli_stmt_bind_param($insertStmt, "sss", $name, $email, $passwordHash);
                        try {
                            $registered = mysqli_stmt_execute($insertStmt);
                        } catch (mysqli_sql_exception $exception) {
                            $registered = false;
                            $insertError = $exception->getCode();
                        }

                        $newUserId = mysqli_insert_id($conn);
                        if (!isset($insertError)) {
                            $insertError = mysqli_stmt_errno($insertStmt);
                        }
                        mysqli_stmt_close($insertStmt);

                        if ($registered) {
                            set_authenticated_user([
                                'id' => $newUserId,
                                'name' => $name,
                                'email' => $email,
                                'role' => 'Student',
                            ]);
                            header("Location: student/dashboard.php");
                            exit();
                        }

                        if ($insertError === 1062) {
                            $error = "An account with that email address already exists.";
                        } else {
                            error_log("LabFix student registration failed with database error " . $insertError);
                            $error = "Registration is temporarily unavailable. Please try again.";
                        }
                    }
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - LabFix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="bi bi-pc-display fs-1 text-primary"></i>
                            <h2 class="mt-2">Join LabFix</h2>
                            <p class="text-muted">Create your student account</p>
                        </div>

                        <?php if ($error !== "") { ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo e($error); ?>
                            </div>
                        <?php } ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" id="name" name="name" class="form-control"
                                       maxlength="100" autocomplete="name" required
                                       value="<?php echo e(posted_string('name')); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       maxlength="100" autocomplete="email" required
                                       value="<?php echo e(posted_string('email')); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" class="form-control"
                                       minlength="8" maxlength="72" autocomplete="new-password" required>
                                <div class="form-text">Use 8 to 72 characters.</div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-person-plus"></i>
                                    Register
                                </button>
                            </div>
                        </form>

                        <p class="text-center mt-3 mb-0">
                            Already registered? <a href="login.php">Log in</a>
                        </p>
                    </div>
                </div>
                <p class="text-center text-muted mt-3">© 2026 LabFix</p>
            </div>
        </div>
    </div>
</body>
</html>
