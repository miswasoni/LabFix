<?php

require_once "config/auth.php";
require_role('Admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit("Method not allowed.");
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit("Invalid request token.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid issue ID.");
}

require_once "config/db.php";

$stmt = mysqli_prepare($conn, "DELETE FROM issues WHERE id = ?");
if (!$stmt) {
    error_log("LabFix issue delete preparation failed: " . mysqli_error($conn));
    http_response_code(500);
    exit("The issue could not be deleted.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$deleted = mysqli_stmt_affected_rows($stmt) === 1;
mysqli_stmt_close($stmt);

if (!$deleted) {
    http_response_code(404);
    exit("Issue not found.");
}

header("Location: view_issues.php?deleted=1");
exit();
