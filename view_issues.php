<?php

require_once "config/auth.php";
require_role('Admin');

require_once "config/db.php";

$statuses = ['Pending', 'In Progress', 'Resolved'];
$status = queried_string('status');
$search = trim(queried_string('search'));

if (!in_array($status, $statuses, true)) {
    $status = '';
}

$hasFilters = $status !== '' || $search !== '';
$searchPattern = '%' . $search . '%';
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, student_name, computer_no, lab_no, issue_category, description, date_reported, status
     FROM issues
     WHERE (? = '' OR status = ?)
       AND (? = '' OR student_name LIKE ? OR issue_category LIKE ?
            OR computer_no LIKE ? OR lab_no LIKE ? OR description LIKE ? OR status LIKE ?)
     ORDER BY id DESC"
);

if (!$stmt) {
    error_log("LabFix issue list query preparation failed: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load reported issues.");
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssssss",
    $status,
    $status,
    $search,
    $searchPattern,
    $searchPattern,
    $searchPattern,
    $searchPattern,
    $searchPattern,
    $searchPattern
);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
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

        <?php if (isset($_GET['reported'])) { ?>
            <div class="alert alert-success" role="alert">Issue reported successfully.</div>
        <?php } elseif (isset($_GET['updated'])) { ?>
            <div class="alert alert-success" role="alert">Issue updated successfully.</div>
        <?php } elseif (isset($_GET['deleted'])) { ?>
            <div class="alert alert-success" role="alert">Issue deleted successfully.</div>
        <?php } ?>

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-6">
                <label for="search" class="visually-hidden">Search issues</label>
                <input type="search" id="search" name="search" class="form-control"
                       placeholder="Search issues..." value="<?php echo e($search); ?>">
            </div>
            <div class="col-md-3">
                <label for="status" class="visually-hidden">Filter by status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $option) { ?>
                        <option value="<?php echo e($option); ?>" <?php echo $status === $option ? 'selected' : ''; ?>>
                            <?php echo e($option); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="view_issues.php" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>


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

                            <?php if (mysqli_num_rows($result) === 0) { ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <?php echo $hasFilters ? 'No matching issues found.' : 'No issues found.'; ?>
                                    </td>
                                </tr>
                            <?php } ?>

                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?php echo (int) $row['id']; ?></td>
                                    <td><?php echo e($row['student_name']); ?></td>
                                    <td><?php echo e($row['computer_no']); ?></td>
                                    <td><?php echo e($row['lab_no']); ?></td>
                                    <td><?php echo e($row['issue_category']); ?></td>
                                    <td><?php echo nl2br(e($row['description'])); ?></td>
                                    <td><?php echo e($row['date_reported']); ?></td>
                                    <td>
                                        <?php if ($row['status'] === "Pending") { ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php } elseif ($row['status'] === "In Progress") { ?>
                                            <span class="badge bg-primary">In Progress</span>
                                        <?php } else { ?>
                                            <span class="badge bg-success"><?php echo e($row['status']); ?></span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="edit_issue.php?id=<?php echo (int) $row['id']; ?>"
                                           class="btn btn-sm btn-warning">Edit</a>
                                        <form method="POST" action="delete_issue.php" class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this issue?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                            <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>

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
<?php mysqli_stmt_close($stmt); ?>