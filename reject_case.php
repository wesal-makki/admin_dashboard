<?php
include "../db_connect.php";

if (isset($_POST['case_id']) && isset($_POST['reject_reason'])) {
    $case_id = $_POST['case_id'];
    $reason = $_POST['reject_reason'];

    $sql = "UPDATE cases SET status='Rejected', reject_reason='$reason' WHERE case_id='$case_id'";
    mysqli_query($conn, $sql);
}

header("Location: dashboard.php?page=manage_cases");
exit;
?>