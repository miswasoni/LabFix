<?php

require_once "../config/auth.php";
require_role('Student', '../login.php', '../index.php');

require_once "../config/db.php";

$userId = (int) $_SESSION['user_id'];
$stmt = mysqli_prepare(
    $conn,
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 'Pending'), 0) AS pending,
        COALESCE(SUM(status = 'In Progress'), 0) AS in_progress,
        COALESCE(SUM(status = 'Resolved'), 0) AS resolved
     FROM issues
     WHERE user_id = ?"
);

if (!$stmt) {
    error_log("LabFix student dashboard query preparation failed: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load the student dashboard.");
}

mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$statistics = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$recentStmt = mysqli_prepare(
    $conn,
    "SELECT issue_category, computer_no, lab_no, date_reported, status
     FROM issues
     WHERE user_id = ?
     ORDER BY id DESC
     LIMIT 5"
);

if (!$recentStmt) {
    error_log("LabFix student recent issue query preparation failed: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load recent issues.");
}

mysqli_stmt_bind_param($recentStmt, "i", $userId);
mysqli_stmt_execute($recentStmt);
$recentIssues = mysqli_stmt_get_result($recentStmt);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - LabFix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="bi bi-pc-display"></i> LabFix
            </a>
            <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 text-white">
                <span><?php echo e($_SESSION['user_name']); ?></span>
                <a class="btn btn-primary btn-sm" href="report_issue.php">Report Issue</a>
                <a class="btn btn-outline-light btn-sm" href="my_issues.php">My Issues</a>
                <a class="btn btn-outline-light btn-sm" href="../logout.php">Log out</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="mb-4">
            <h1 class="h3">Student Dashboard</h1>
            <p class="text-muted mb-0">Welcome, <?php echo e($_SESSION['user_name']); ?>.</p>
        </div>

        <div class="row g-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Your Issues</div>
                        <div class="display-6"><?php echo (int) $statistics['total']; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Pending</div>
                        <div class="display-6"><?php echo (int) $statistics['pending']; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">In Progress</div>
                        <div class="display-6"><?php echo (int) $statistics['in_progress']; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted">Resolved</div>
                        <div class="display-6"><?php echo (int) $statistics['resolved']; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Recent Issues</h2>
                    <a href="my_issues.php">View all</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Issue</th>
                                <th>Computer</th>
                                <th>Lab</th>
                                <th>Date Reported</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recentIssues) === 0) { ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        You have not reported any issues yet.
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php while ($issue = mysqli_fetch_assoc($recentIssues)) { ?>
                                <tr>
                                    <td><?php echo e($issue['issue_category']); ?></td>
                                    <td><?php echo e($issue['computer_no']); ?></td>
                                    <td><?php echo e($issue['lab_no']); ?></td>
                                    <td><?php echo e($issue['date_reported']); ?></td>
                                    <td>
                                        <?php if ($issue['status'] === 'Pending') { ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php } elseif ($issue['status'] === 'In Progress') { ?>
                                            <span class="badge bg-info text-dark">In Progress</span>
                                        <?php } else { ?>
                                            <span class="badge bg-success"><?php echo e($issue['status']); ?></span>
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
<?php mysqli_stmt_close($recentStmt); ?>
