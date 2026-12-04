<?php

require_once "../config/auth.php";
require_role('Student', '../login.php', '../index.php');

require_once "../config/db.php";

$error = "";
$categories = ['Hardware', 'Software', 'Network', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = "Your session expired. Please try again.";
    } else {
        $computerNo = trim(posted_string('computer_no'));
        $labNo = trim(posted_string('lab_no'));
        $category = posted_string('issue_category');
        $description = trim(posted_string('description'));

        if ($computerNo === '' || strlen($computerNo) > 20) {
            $error = "Enter a computer number of up to 20 characters.";
        } elseif ($labNo === '' || strlen($labNo) > 20) {
            $error = "Enter a lab number of up to 20 characters.";
        } elseif (!in_array($category, $categories, true)) {
            $error = "Select a valid issue category.";
        } elseif ($description === '' || strlen($description) > 65535) {
            $error = "Enter an issue description.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO issues
                    (user_id, student_name, computer_no, lab_no, issue_category, description, date_reported, status)
                 VALUES (?, ?, ?, ?, ?, ?, CURDATE(), 'Pending')"
            );

            if (!$stmt) {
                error_log("LabFix student issue insert preparation failed: " . mysqli_error($conn));
                $error = "Your issue could not be submitted. Please try again.";
            } else {
                $userId = (int) $_SESSION['user_id'];
                $studentName = $_SESSION['user_name'];
                mysqli_stmt_bind_param(
                    $stmt,
                    "isssss",
                    $userId,
                    $studentName,
                    $computerNo,
                    $labNo,
                    $category,
                    $description
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                header("Location: my_issues.php?reported=1");
                exit();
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
    <title>Report Issue - LabFix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="bi bi-pc-display"></i> LabFix
            </a>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-light btn-sm" href="dashboard.php">Dashboard</a>
                <a class="btn btn-outline-light btn-sm" href="my_issues.php">My Issues</a>
                <a class="btn btn-outline-light btn-sm" href="../logout.php">Log out</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-4">Report a Computer Lab Issue</h1>

                        <?php if ($error !== "") { ?>
                            <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
                        <?php } ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                            <div class="mb-3">
                                <label for="computer_no" class="form-label">Computer Number</label>
                                <input type="text" id="computer_no" name="computer_no" class="form-control"
                                       maxlength="20" placeholder="Example: PC-12" required
                                       value="<?php echo e(posted_string('computer_no')); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="lab_no" class="form-label">Lab Number</label>
                                <input type="text" id="lab_no" name="lab_no" class="form-control"
                                       maxlength="20" placeholder="Example: Lab-1" required
                                       value="<?php echo e(posted_string('lab_no')); ?>">
                            </div>

                            <div class="mb-3">
                                <label for="issue_category" class="form-label">Issue Category</label>
                                <select id="issue_category" name="issue_category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $option) { ?>
                                        <option value="<?php echo e($option); ?>"
                                            <?php echo (posted_string('issue_category') === $option) ? 'selected' : ''; ?>>
                                            <?php echo e($option); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Describe the Problem</label>
                                <textarea id="description" name="description" class="form-control"
                                          rows="5" maxlength="65535" required><?php echo e(posted_string('description')); ?></textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Submit Issue
                                </button>
                                <a href="my_issues.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
