<?php

require_once "config/auth.php";
require_role('Admin');

require_once "config/db.php";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = "Your session expired. Please try again.";
    } else {
        $currentPassword = posted_string('current_password');
        $newPassword = posted_string('new_password');
        $confirmPassword = posted_string('confirm_password');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $error = "Complete all password fields.";
        } elseif (strlen($newPassword) < 8 || strlen($newPassword) > 72) {
            $error = "The new password must be between 8 and 72 characters.";
        } elseif (!hash_equals($newPassword, $confirmPassword)) {
            $error = "The new password and confirmation do not match.";
        } else {
            $userId = (int) $_SESSION['user_id'];
            $selectStmt = mysqli_prepare(
                $conn,
                "SELECT password FROM users WHERE id = ? AND role = 'Admin' LIMIT 1"
            );

            if (!$selectStmt) {
                error_log("LabFix settings password query preparation failed: " . mysqli_error($conn));
                $error = "The password could not be changed. Please try again.";
            } else {
                mysqli_stmt_bind_param($selectStmt, "i", $userId);
                mysqli_stmt_execute($selectStmt);
                $account = mysqli_fetch_assoc(mysqli_stmt_get_result($selectStmt));
                mysqli_stmt_close($selectStmt);

                if (!$account) {
                    $error = "The Admin account could not be found.";
                } else {
                    $storedPassword = $account['password'];
                    $passwordInfo = password_get_info($storedPassword);
                    $looksHashed = !empty($passwordInfo['algo']) || str_starts_with($storedPassword, '$');
                    $currentPasswordValid = $looksHashed
                        ? password_verify($currentPassword, $storedPassword)
                        : hash_equals($storedPassword, $currentPassword);

                    if (!$currentPasswordValid) {
                        $error = "The current password is incorrect.";
                    } else {
                        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                        $updateStmt = mysqli_prepare(
                            $conn,
                            "UPDATE users SET password = ? WHERE id = ? AND role = 'Admin'"
                        );

                        if (!$updateStmt) {
                            error_log("LabFix settings password update preparation failed: " . mysqli_error($conn));
                            $error = "The password could not be changed. Please try again.";
                        } else {
                            mysqli_stmt_bind_param($updateStmt, "si", $newHash, $userId);
                            $updated = mysqli_stmt_execute($updateStmt);
                            mysqli_stmt_close($updateStmt);

                            if ($updated) {
                                $success = "Your password was changed successfully.";
                            } else {
                                error_log("LabFix settings password update failed for user ID " . $userId);
                                $error = "The password could not be changed. Please try again.";
                            }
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
    <title>Admin Settings - LabFix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-pc-display"></i> LabFix
            </a>
            <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-4">Admin Settings</h1>

                        <?php if ($error !== "") { ?>
                            <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
                        <?php } ?>
                        <?php if ($success !== "") { ?>
                            <div class="alert alert-success" role="alert"><?php echo e($success); ?></div>
                        <?php } ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" id="current_password" name="current_password"
                                       class="form-control" autocomplete="current-password" required>
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" id="new_password" name="new_password"
                                       class="form-control" minlength="8" maxlength="72"
                                       autocomplete="new-password" required>
                                <div class="form-text">Use 8 to 72 characters.</div>
                            </div>

                            <div class="mb-4">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" id="confirm_password" name="confirm_password"
                                       class="form-control" minlength="8" maxlength="72"
                                       autocomplete="new-password" required>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Change Password</button>
                                <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
