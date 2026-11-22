<?php
include "config/db.php";

// Get ID from URL
$id = $_GET['id'];

// Delete issue
$query = "DELETE FROM issues WHERE id = $id";

if (mysqli_query($conn, $query)) {
    header("Location: view_issues.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>