<?php
include "../db_connect.php";

if (isset($_POST['case_id'])) {

    $case_id = $_POST['case_id'];
    $target  = $_POST['target'];

        $updateTarget = "UPDATE cases SET target='$target' WHERE case_id='$case_id'";
        mysqli_query($conn, $updateTarget);

            $sql = "UPDATE cases SET status='Approved' WHERE case_id='$case_id'";
            mysqli_query($conn, $sql);

                $userSql = "UPDATE users 
                            SET affected=1 
                            WHERE user_id=(SELECT user_id FROM cases WHERE case_id='$case_id')";
                mysqli_query($conn, $userSql);
}

header("Location: dashboard.php?page=manage_cases");
exit;
?>