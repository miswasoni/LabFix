
<?php
require_once "config/auth.php";
require_role('Admin');

require_once "config/db.php";

// Fetch issue categories and count
$query = "SELECT issue_category, COUNT(*) AS total_issues
          FROM issues
          WHERE issue_category IS NOT NULL
          AND issue_category != ''
          GROUP BY issue_category
          ORDER BY issue_category ASC";

$result = mysqli_query($conn, $query);

if (!$result) {
    error_log("Category query failed: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load issue categories.");
}

$totalCategories = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Categories - LabFix</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">LabFix</a>

        <a href="index.php" class="btn btn-outline-light">
            Dashboard
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Issue Categories</h2>

        <span class="badge bg-primary fs-6">
            Total Categories: <?php echo $totalCategories; ?>
        </span>
    </div>

    <p class="text-muted">
        View different types of issues reported in the computer lab.
    </p>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Sr. No.</th>
                            <th>Issue Category</th>
                            <th>Total Reported Issues</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($totalCategories === 0) { ?>

                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                No issue categories found.
                            </td>
                        </tr>

                    <?php } else { ?>

                        <?php $i = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>
                                <td><?php echo $i++; ?></td>

                                <td>
                                    <strong>
                                        <?php echo e($row['issue_category']); ?>
                                    </strong>
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        <?php echo (int)$row['total_issues']; ?>
                                    </span>
                                </td>
                            </tr>

                        <?php } ?>

                    <?php } ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <a href="index.php" class="btn btn-secondary mt-4">
        Back to Dashboard
    </a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php mysqli_free_result($result); ?>
