<?php

require_once "config/auth.php";
require_role('Admin');

require_once "config/db.php";

$result = mysqli_query($conn, "SELECT id, name, email, role FROM users ORDER BY id DESC");
if (!$result) {
    error_log("LabFix user list query failed: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load users.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Management - LabFix</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<div class="container py-5">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2>
                <i class="bi bi-people"></i>
                User Management
            </h2>

            <p class="text-muted mb-0">
                View registered users
            </p>

        </div>

        <a href="index.php" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Dashboard

        </a>

    </div>


    <!-- Users Table -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>
                                <?php echo (int) $row['id']; ?>
                            </td>

                            <td>
                                <?php echo e($row['name']); ?>
                            </td>

                            <td>
                                <?php echo e($row['email']); ?>
                            </td>

                            <td>

                                <?php if ($row['role'] === 'Admin') { ?>

                                    <span class="badge bg-danger">
                                        Admin
                                    </span>

                                <?php } elseif ($row['role'] === 'Student') { ?>

                                    <span class="badge bg-primary">
                                        Student
                                    </span>

                                <?php } else { ?>

                                    <span class="badge bg-secondary">
                                        <?php echo e($row['role']); ?>
                                    </span>

                                <?php } ?>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>

</html>