<?php

require_once "config/auth.php";
require_role('Admin');

require_once "config/db.php";

// Total Issues
$total_query = "SELECT COUNT(*) AS total FROM issues";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_issues = $total_row['total'];

// Pending Issues
$pending_query = "SELECT COUNT(*) AS total FROM issues WHERE status = 'Pending'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_row = mysqli_fetch_assoc($pending_result);
$pending_issues = $pending_row['total'];

// In Progress Issues
$progress_query = "SELECT COUNT(*) AS total FROM issues WHERE status = 'In Progress'";
$progress_result = mysqli_query($conn, $progress_query);
$progress_row = mysqli_fetch_assoc($progress_result);
$progress_issues = $progress_row['total'];

// Resolved Issues
$resolved_query = "SELECT COUNT(*) AS total FROM issues WHERE status = 'Resolved'";
$resolved_result = mysqli_query($conn, $resolved_query);
$resolved_row = mysqli_fetch_assoc($resolved_result);
$resolved_issues = $resolved_row['total'];


// Recent Issues
$recent_query = "SELECT * FROM issues ORDER BY id DESC LIMIT 3";
$recent_result = mysqli_query($conn, $recent_query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Computer Lab Issue Reporting System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #212529;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px 15px;
        }

        .sidebar .brand {
            color: white;
            font-size: 20px;
            font-weight: bold;
            padding: 10px;
            margin-bottom: 25px;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #0d6efd;
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 25px;
        }

        /* Top Navbar */
        .topbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 24px;
        }

        .table-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        }

        .quick-action-card {
            height: 260px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .quick-action-card p {
            flex-grow: 1;
        }

        .quick-action-card .btn {
            margin-top: auto;
        }

        /* Responsive */
        @media (max-width: 768px) {

            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .sidebar .brand span,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                text-align: center;
            }

            .sidebar i {
                font-size: 20px;
            }

            .main-content {
                margin-left: 70px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <div class="brand">
            <i class="bi bi-pc-display"></i>
            <span> LabFix </span>
        </div>

        <a href="index.php" class="active">
            <i class="bi bi-grid-fill"></i>
            <span> Dashboard</span>
        </a>

       
        <a href="issue_categories.php">
            <i class="bi bi-tags"></i>
            <span>Issue Categories</span>
        </a>
        

        <a href="view_issues.php">
            <i class="bi bi-list-task"></i>
            <span> Manage Issues</span>
        </a>

        <a href="users.php">
            <i class="bi bi-people"></i>
            <span> Users</span>
        </a>

        <hr class="text-secondary">

        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h4 class="mb-0">Dashboard</h4>
                <small class="text-muted">
                    Computer Lab Issue Reporting System
                </small>
            </div>

            <div class="d-flex align-items-center gap-3">

                <form action="view_issues.php" method="GET" class="input-group d-none d-md-flex">
                    <input type="text"
                        class="form-control"
                        name="search"
                        aria-label="Search issues"
                        placeholder="Search issues...">

                    <button type="submit" class="btn btn-primary" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                <div class="dropdown">

                    <button class="btn btn-light dropdown-toggle"
                        data-bs-toggle="dropdown">

                        <i class="bi bi-person-circle"></i>
                        <?php echo e($_SESSION['user_name']); ?>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item" href="profile.php">
                                <i class="bi bi-person"></i>
                                Profile
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="settings.php">
                                <i class="bi bi-gear"></i>
                                Settings
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger" href="logout.php">
                                Logout
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </div>


        <!-- Welcome Section -->
        <div class="mb-4">

            <h3>Welcome, <?php echo e($_SESSION['user_name']); ?> 👋</h3>

            <p class="text-muted">
                Monitor and manage computer lab issues efficiently.
            </p>

        </div>


        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">

            <!-- Total Issues -->
            <div class="col-md-6 col-lg-3">

                <div class="card stat-card p-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Total Issues</p>
                            <h3><?php echo $total_issues; ?></h3>
                        </div>

                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>

                    </div>

                </div>

            </div>


            <!-- Pending Issues -->
            <div class="col-md-6 col-lg-3">

                <div class="card stat-card p-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Pending</p>
                            <h3><?php echo $pending_issues; ?></h3>
                        </div>

                        <div class="stat-icon bg-warning-subtle text-warning">
                            <i class="bi bi-clock"></i>
                        </div>

                    </div>

                </div>

            </div>


            <!-- In Progress -->
            <div class="col-md-6 col-lg-3">

                <div class="card stat-card p-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">In Progress</p>
                            <h3><?php echo $progress_issues; ?></h3>
                        </div>

                        <div class="stat-icon bg-info-subtle text-info">
                            <i class="bi bi-tools"></i>
                        </div>

                    </div>

                </div>

            </div>


            <!-- Resolved -->
            <div class="col-md-6 col-lg-3">

                <div class="card stat-card p-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p class="text-muted mb-1">Resolved</p>
                            <h3><?php echo $resolved_issues; ?></h3>
                        </div>

                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Recent Issues -->
        <div class="card table-card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h5 class="mb-0">
                        Recent Issues
                    </h5>

                    <a href="report_issue.php" class="btn btn-primary btn-sm">

                        <i class="bi bi-plus-circle"></i>
                        Report New Issue

                    </a>

                </div>


                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th>Issue</th>
                                <th>Computer</th>
                                <th>Lab</th>
                                <th>Reported By</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                                <?php while ($row = mysqli_fetch_assoc($recent_result)) { ?>

                                <tr>

                                    <td>
                                        <?php echo (int) $row['id']; ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo e($row['issue_category']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo e($row['computer_no']); ?>
                                    </td>

                                    <td>
                                        <?php echo e($row['lab_no']); ?>
                                    </td>

                                    <td>
                                        <?php echo e($row['student_name']); ?>
                                    </td>

                                    <td>

                                        <?php if ($row['status'] == 'Pending') { ?>

                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>

                                        <?php } elseif ($row['status'] == 'In Progress') { ?>

                                            <span class="badge bg-info">
                                                In Progress
                                            </span>

                                        <?php } else { ?>

                                            <span class="badge bg-success">
                                                Resolved
                                            </span>

                                        <?php } ?>

                                    </td>

                                    <td>

                                        <a href="view_issues.php"
                                        class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="edit_issue.php?id=<?php echo (int) $row['id']; ?>"
                                        class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                    </td>

                                </tr>

                                <?php } ?>

                                
                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <!-- Quick Actions -->
        <div class="row mt-4 g-4">

            <div class="col-12 col-md-4 d-flex">

                <div class="card quick-action-card text-center p-4 shadow-sm border-0 w-100">

                    <i class="bi bi-plus-circle text-primary fs-1"></i>

                    <h5 class="mt-3">
                        Report Issue
                    </h5>

                    <p class="text-muted">
                        Report a new computer or lab issue.
                    </p>

                    <a href="report_issue.php" class="btn btn-primary">
                        Report Now
                    </a>

                </div>

            </div>


            <div class="col-12 col-md-4 d-flex">

                <div class="card quick-action-card text-center p-4 shadow-sm border-0 w-100">

                    <i class="bi bi-pc-display text-success fs-1"></i>

                    <h5 class="mt-3">
                        Manage Computers
                    </h5>

                    <p class="text-muted">
                        View and manage lab computers.
                    </p>

                    <a href="view_issues.php" class="btn btn-success">
                        Manage
                    </a>

                </div>

            </div>


            <div class="col-12 col-md-4 d-flex">

                <div class="card quick-action-card text-center p-4 shadow-sm border-0 w-100">

                    <i class="bi bi-clipboard-data text-warning fs-1"></i>

                    <h5 class="mt-3">
                        View Reports
                    </h5>

                    <p class="text-muted">
                        Check issue statistics and reports.
                    </p>

                    <a href="view_issues.php" class="btn btn-warning">
                        View Reports
                    </a>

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