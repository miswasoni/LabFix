<?php
include "config/db.php";

$query = "SELECT * FROM issues ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Issues</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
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
                <a href="index.php" class="btn btn-outline-light me-2">
                    Dashboard
                </a>

                <a href="report_issue.php" class="btn btn-primary me-2">
                    Report Issue
                </a>

                <a href="view_issues.php" class="btn btn-success">
                    View Issues
                </a>
            </div>

        </div>
    </nav>


    <!-- Main Content -->
    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>All Reported Issues</h2>

            <a href="report_issue.php" class="btn btn-primary">
                + Report New Issue
            </a>

        </div>


        <!-- Table Card -->
        <div class="card shadow-sm">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">

                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Computer No.</th>
                                <th>Lab No.</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>

                            <tr>

                                <td><?php echo $row['id']; ?></td>

                                <td><?php echo $row['student_name']; ?></td>

                                <td><?php echo $row['computer_no']; ?></td>

                                <td><?php echo $row['lab_no']; ?></td>

                                <td>
                                    <?php echo $row['issue_category']; ?>
                                </td>

                                <td>
                                    <?php echo $row['description']; ?>
                                </td>

                                <td>
                                    <?php echo $row['date_reported']; ?>
                                </td>


                                <!-- Status Badge -->
                                <td>

                                    <?php if ($row['status'] == "Pending") { ?>

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    <?php } elseif ($row['status'] == "In Progress") { ?>

                                        <span class="badge bg-primary">
                                            In Progress
                                        </span>

                                    <?php } else { ?>

                                        <span class="badge bg-success">
                                            Resolved
                                        </span>

                                    <?php } ?>

                                </td>


                                <!-- Action Buttons -->
                                <td>

                                    <a href="edit_issue.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <a href="delete_issue.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this issue?');">
                                        Delete
                                    </a>

                                </td>

                            </tr>

                            <?php
                            }
                            ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>