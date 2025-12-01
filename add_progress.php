<?php
include '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo "Invalid request.";
    exit;
}

$case_id = intval($_POST['case_id']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$date = mysqli_real_escape_string($conn, $_POST['date']);

$query = "INSERT INTO progress_updates (case_id, description, date)
          VALUES ('$case_id', '$description', '$date')";

if (mysqli_query($conn, $query)) {
    echo "success";
} else {
    echo "error";
}