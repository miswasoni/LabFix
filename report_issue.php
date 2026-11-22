<?php
include "config/db.php";

if (isset($_POST['submit'])) {

    $student_name = $_POST['student_name'];
    $computer_no = $_POST['computer_no'];
    $lab_no = $_POST['lab_no'];
    $issue_category = $_POST['issue_category'];
    $description = $_POST['description'];
    $date_reported = $_POST['date_reported'];
    $status = "Pending";

    $query = "INSERT INTO issues
    (student_name, computer_no, lab_no, issue_category, description, date_reported, status)
    VALUES
    ('$student_name', '$computer_no', '$lab_no', '$issue_category',
    '$description', '$date_reported', '$status')";

    if (mysqli_query($conn, $query)) {

        echo "<script>
                alert('Issue Reported Successfully!');
                window.location.href='view_issues.php';
              </script>";

    } else {
        echo "Error: " . mysqli_error($conn);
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
                                    placeholder="Enter student name"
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

                                    <option value="Hardware">
                                        Hardware
                                    </option>

                                    <option value="Software">
                                        Software
                                    </option>

                                    <option value="Network">
                                        Network
                                    </option>

                                    <option value="Other">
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
                                    required></textarea>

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