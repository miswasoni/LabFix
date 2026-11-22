<?php
include "config/db.php";

// Check if ID exists
if (!isset($_GET['id'])) {
    header("Location: view_issues.php");
    exit();
}

$id = $_GET['id'];

// Fetch existing issue
$query = "SELECT * FROM issues WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Update issue
if (isset($_POST['update'])) {

    $student_name = $_POST['student_name'];
    $computer_no = $_POST['computer_no'];
    $lab_no = $_POST['lab_no'];
    $issue_category = $_POST['issue_category'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $update_query = "UPDATE issues SET
        student_name = '$student_name',
        computer_no = '$computer_no',
        lab_no = '$lab_no',
        issue_category = '$issue_category',
        description = '$description',
        status = '$status'
        WHERE id = $id";

    if (mysqli_query($conn, $update_query)) {
        header("Location: view_issues.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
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


                        <form method="POST">

                            <!-- Student Name -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Student Name
                                </label>

                                <input
                                    type="text"
                                    name="student_name"
                                    class="form-control"
                                    value="<?php echo $row['student_name']; ?>"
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
                                    value="<?php echo $row['computer_no']; ?>"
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
                                    value="<?php echo $row['lab_no']; ?>"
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
                                        <?php if ($row['issue_category'] == "Hardware") echo "selected"; ?>>
                                        Hardware
                                    </option>

                                    <option value="Software"
                                        <?php if ($row['issue_category'] == "Software") echo "selected"; ?>>
                                        Software
                                    </option>

                                    <option value="Network"
                                        <?php if ($row['issue_category'] == "Network") echo "selected"; ?>>
                                        Network
                                    </option>

                                    <option value="Other"
                                        <?php if ($row['issue_category'] == "Other") echo "selected"; ?>>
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
                                    required><?php echo $row['description']; ?></textarea>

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
                                        <?php if ($row['status'] == "Pending") echo "selected"; ?>>
                                        Pending
                                    </option>

                                    <option value="In Progress"
                                        <?php if ($row['status'] == "In Progress") echo "selected"; ?>>
                                        In Progress
                                    </option>

                                    <option value="Resolved"
                                        <?php if ($row['status'] == "Resolved") echo "selected"; ?>>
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