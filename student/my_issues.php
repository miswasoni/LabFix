<?php

require_once "../config/auth.php";
require_role('Student', '../login.php', '../index.php');

require_once "../config/db.php";

$userId = (int) $_SESSION['user_id'];
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, computer_no, lab_no, issue_category, description, date_reported, status
     FROM issues
     WHERE user_id = ?
     ORDER BY id DESC"
);

if (!$stmt) {
    error_log("LabFix student issue list query preparation failed: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load your issues.");
}

mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Issues - LabFix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">LabFix</a>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-light btn-sm" href="dashboard.php">Dashboard</a>
                <a class="btn btn-primary btn-sm" href="report_issue.php">Report Issue</a>
                <a class="btn btn-outline-light btn-sm" href="../logout.php">Log out</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h3 mb-1">My Reported Issues</h1>
                <p class="text-muted mb-0">Only issues reported by your account are shown here.</p>
            </div>
            <a href="report_issue.php" class="btn btn-primary">+ Report New Issue</a>
        </div>

        <?php if (isset($_GET['reported'])) { ?>
            <div class="alert alert-success" role="alert">Your issue was reported successfully.</div>
        <?php } ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Issue</th>
                                <th>Computer</th>
                                <th>Lab</th>
                                <th>Description</th>
                                <th>Date Reported</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) === 0) { ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        You have not reported any issues yet.
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?php echo e($row['issue_category']); ?></td>
                                    <td><?php echo e($row['computer_no']); ?></td>
                                    <td><?php echo e($row['lab_no']); ?></td>
                                    <td><?php echo nl2br(e($row['description'])); ?></td>
                                    <td><?php echo e($row['date_reported']); ?></td>
                                    <td>
                                        <?php if ($row['status'] === 'Pending') { ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php } elseif ($row['status'] === 'In Progress') { ?>
                                            <span class="badge bg-info text-dark">In Progress</span>
                                        <?php } else { ?>
                                            <span class="badge bg-success"><?php echo e($row['status']); ?></span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
<?php mysqli_stmt_close($stmt); ?>
