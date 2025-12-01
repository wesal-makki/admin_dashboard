<?php
include "../db_connect.php";

if (isset($_POST['donation_id'])) {
    $donation_id = $_POST['donation_id'];

    $sql = "UPDATE donations SET status='Approved' WHERE donation_id='$donation_id'";
    mysqli_query($conn, $sql);

        $userSql = "UPDATE users 
                    SET donor=1 
                    WHERE user_id=(SELECT user_id FROM donations WHERE donation_id='$donation_id')";
        mysqli_query($conn, $userSql);
}

header("Location: dashboard.php?page=manage_donations");
exit;
?>