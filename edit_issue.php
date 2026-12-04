<?php

require_once "config/auth.php";
require_role('Admin');

require_once "config/db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit("Issue not found.");
}

$fetchStmt = mysqli_prepare($conn, "SELECT * FROM issues WHERE id = ?");
if (!$fetchStmt) {
    error_log("LabFix edit issue query preparation failed: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load the issue.");
}

mysqli_stmt_bind_param($fetchStmt, "i", $id);
mysqli_stmt_execute($fetchStmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($fetchStmt));
mysqli_stmt_close($fetchStmt);

if (!$row) {
    http_response_code(404);
    exit("Issue not found.");
}

$error = "";
$categories = ['Hardware', 'Software', 'Network', 'Other'];
$statuses = ['Pending', 'In Progress', 'Resolved'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = "Your session expired. Please try again.";
    } else {
        $studentName = trim(posted_string('student_name'));
        $computerNo = trim(posted_string('computer_no'));
        $labNo = trim(posted_string('lab_no'));
        $category = posted_string('issue_category');
        $description = trim(posted_string('description'));
        $status = posted_string('status');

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
        } elseif (!in_array($status, $statuses, true)) {
            $error = "Select a valid issue status.";
        } else {
            $updateStmt = mysqli_prepare(
                $conn,
                "UPDATE issues
                 SET student_name = ?, computer_no = ?, lab_no = ?, issue_category = ?,
                     description = ?, status = ?
                 WHERE id = ?"
            );

            if (!$updateStmt) {
                error_log("LabFix issue update preparation failed: " . mysqli_error($conn));
                $error = "The issue could not be updated. Please try again.";
            } else {
                mysqli_stmt_bind_param(
                    $updateStmt,
                    "ssssssi",
                    $studentName,
                    $computerNo,
                    $labNo,
                    $category,
                    $description,
                    $status,
                    $id
                );
                mysqli_stmt_execute($updateStmt);
                mysqli_stmt_close($updateStmt);
                header("Location: view_issues.php?updated=1");
                exit();
            }
        }

        $row['student_name'] = $studentName;
        $row['computer_no'] = $computerNo;
        $row['lab_no'] = $labNo;
        $row['issue_category'] = $category;
        $row['description'] = $description;
        $row['status'] = $status;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Issue</title>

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
                            Edit Reported Issue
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
                                    maxlength="100"
                                    value="<?php echo e($row['student_name']); ?>"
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
                                    maxlength="20"
                                    value="<?php echo e($row['computer_no']); ?>"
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
                                    maxlength="20"
                                    value="<?php echo e($row['lab_no']); ?>"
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

                                    <option value="Hardware"
                                        <?php if ($row['issue_category'] === "Hardware") echo "selected"; ?>>
                                        Hardware
                                    </option>

                                    <option value="Software"
                                        <?php if ($row['issue_category'] === "Software") echo "selected"; ?>>
                                        Software
                                    </option>

                                    <option value="Network"
                                        <?php if ($row['issue_category'] === "Network") echo "selected"; ?>>
                                        Network
                                    </option>

                                    <option value="Other"
                                        <?php if ($row['issue_category'] === "Other") echo "selected"; ?>>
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
                                    maxlength="65535"
                                    required><?php echo e($row['description']); ?></textarea>

                            </div>


                            <!-- Status -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Issue Status
                                </label>

                                <select
                                    name="status"
                                    class="form-select"
                                    required>

                                    <option value="Pending"
                                        <?php if ($row['status'] === "Pending") echo "selected"; ?>>
                                        Pending
                                    </option>

                                    <option value="In Progress"
                                        <?php if ($row['status'] === "In Progress") echo "selected"; ?>>
                                        In Progress
                                    </option>

                                    <option value="Resolved"
                                        <?php if ($row['status'] === "Resolved") echo "selected"; ?>>
                                        Resolved
                                    </option>

                                </select>

                            </div>


                            <!-- Buttons -->
                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    name="update"
                                    class="btn btn-warning">
                                    Update Issue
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