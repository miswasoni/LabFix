<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "lab_issue_db"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>


