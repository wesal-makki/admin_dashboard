<?php
include '../db_connect.php';

if (!isset($_GET['update_id'])) {
    echo "update_id required";
    exit;
}

$update_id = intval($_GET['update_id']);

mysqli_query($conn, "DELETE FROM progress_updates WHERE update_id = $update_id");

echo "success";