<?php
include "../db_connect.php";

if (isset($_POST['donation_id']) && isset($_POST['reject_reason'])) {
    $donation_id = $_POST['donation_id'];
    $reason = mysqli_real_escape_string($conn, $_POST['reject_reason']);

    $sql = "UPDATE donations SET status='Rejected', reject_reason='$reason' WHERE donation_id='$donation_id'";
    mysqli_query($conn, $sql);
}

header("Location: dashboard.php?page=manage_donations");
exit;
?>