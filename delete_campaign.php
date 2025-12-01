<?php
include '../db_connect.php';

$camp_id = $_GET['camp_id'];

$conn->query("DELETE FROM campaigns WHERE camp_id = $camp_id");

header("Location: dashboard.php?page=manage_campaigns");
exit;
?>