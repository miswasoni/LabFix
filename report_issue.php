<?php

require_once "config/auth.php";
require_role('Admin');

require_once "config/db.php";

$error = "";
$categories = ['Hardware', 'Software', 'Network', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = "Your session expired. Please try again.";
    } else {
        $studentName = trim(posted_string('student_name'));
        $computerNo = trim(posted_string('computer_no'));
        $labNo = trim(posted_string('lab_no'));
        $category = posted_string('issue_category');
        $description = trim(posted_string('description'));
        $dateReported = posted_string('date_reported');
        $date = DateTime::createFromFormat('!Y-m-d', $dateReported);

        if ($studentName === '' || mb_strlen($studentName, 'UTF-8') > 100) {
            $error = "Enter a student name of up to 100 characters.";
        } elseif ($computerNo === '' || strlen($computerNo) > 20) {
            $error = "Enter a computer number of up to 20 characters.";
        } elseif ($labNo === '' || strlen($labNo) > 20) {
            $error = "Enter a lab number of up to 20 characters.";
        } elseif (!in_array($category, $categories, true)) {
            $error = "Select a valid issue category.";
        } elseif ($description === '' || strlen($description) > 65535) {
            $error = "Enter an issue description.";
        } elseif (
            !$date
            || $date->format('Y-m-d') !== $dateReported
            || $date > new DateTime('today')
        ) {
            $error = "Select a valid date that is not in the future.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO issues
                    (student_name, computer_no, lab_no, issue_category, description, date_reported, status)
                 VALUES (?, ?, ?, ?, ?, ?, 'Pending')"
            );

            if (!$stmt) {
                error_log("LabFix Admin issue insert preparation failed: " . mysqli_error($conn));
                $error = "The issue could not be saved. Please try again.";
            } else {
                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssss",
                    $studentName,
                    $computerNo,
                    $labNo,
                    $category,
                    $description,
                    $dateReported
                );
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                header("Location: view_issues.php?reported=1");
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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Report Issue</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand fw-bold" href="index.php">
                LabFix
            </a>

            <div>

                <a href="index.php"
                   class="btn btn-outline-light me-2">

                    Dashboard

                </a>

                <a href="report_issue.php"
                   class="btn btn-primary me-2">

                    Report Issue

                </a>

                <a href="view_issues.php"
                   class="btn btn-success">

                    View Issues

                </a>

            </div>

        </div>

    </nav>


    <!-- Main Content -->
    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow">

                    <div class="card-body p-4">

                        <h2 class="text-center mb-4">

                            Report Computer Lab Issue

                        </h2>

                        <?php if ($error !== "") { ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo e($error); ?>
                            </div>
                        <?php } ?>

                        <form method="POST">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?php echo e(csrf_token()); ?>">

                            <!-- Student Name -->
                            <div class="mb-3">

                                <label class="form-label">

                                    Student Name

                                </label>

                                <input
                                    type="text"
                                    name="student_name"
                                    class="form-control"
                                    placeholder="Enter student name"
                                    maxlength="100"
                                    value="<?php echo e(posted_string('student_name')); ?>"
                                    required>

                            </div>


                            <!-- Computer Number -->
                            <div class="mb-3">

                                <label class="form-label">

                                    Computer Number

                                </label>

                                <input
                                    type="text"
                                    name="computer_no"
                                    class="form-control"
                                    placeholder="Example: PC-12"
                                    maxlength="20"
                                    value="<?php echo e(posted_string('computer_no')); ?>"
                                    required>

                            </div>


                            <!-- Lab Number -->
                            <div class="mb-3">

                                <label class="form-label">

                                    Lab Number

                                </label>

                                <input
                                    type="text"
                                    name="lab_no"
                                    class="form-control"
                                    placeholder="Example: Lab-1"
                                    maxlength="20"
                                    value="<?php echo e(posted_string('lab_no')); ?>"
                                    required>

                            </div>


                            <!-- Issue Category -->
                            <div class="mb-3">

                                <label class="form-label">

                                    Issue Category

                                </label>

                                <select
                                    name="issue_category"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Select Category
                                    </option>

                                    <option value="Hardware" <?php echo (posted_string('issue_category') === 'Hardware') ? 'selected' : ''; ?>>
                                        Hardware
                                    </option>

                                    <option value="Software" <?php echo (posted_string('issue_category') === 'Software') ? 'selected' : ''; ?>>
                                        Software
                                    </option>

                                    <option value="Network" <?php echo (posted_string('issue_category') === 'Network') ? 'selected' : ''; ?>>
                                        Network
                                    </option>

                                    <option value="Other" <?php echo (posted_string('issue_category') === 'Other') ? 'selected' : ''; ?>>
                                        Other
                                    </option>

                                </select>

                            </div>


                            <!-- Description -->
                            <div class="mb-3">

                                <label class="form-label">

                                    Describe the Problem

                                </label>

                                <textarea
                                    name="description"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Describe the issue clearly..."
                                    maxlength="65535"
                                    required><?php echo e(posted_string('description')); ?></textarea>

                            </div>


                            <!-- Date -->
                            <div class="mb-4">

                                <label class="form-label">

                                    Date Reported

                                </label>

                                <input
                                    type="date"
                                    name="date_reported"
                                    class="form-control"
                                    max="<?php echo e(date('Y-m-d')); ?>"
                                    value="<?php echo e(posted_string('date_reported') ?: date('Y-m-d')); ?>"
                                    required>

                            </div>


                            <!-- Buttons -->
                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    name="submit"
                                    class="btn btn-primary">

                                    Submit Issue

                                </button>

                                <a href="view_issues.php"
                                   class="btn btn-secondary">

                                    Cancel

                                </a>

                            </div>


                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>