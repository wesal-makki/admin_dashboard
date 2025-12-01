<?php
session_start();

include "../db_connect.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE username='$username' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {

        $_SESSION['admin_id']   = $row['admin_id'];
        $_SESSION['admin_name'] = $row['name'];
        $_SESSION['admin_role'] = $row['role'];

        header("Location: dashboard.php");
        exit;

    } else {
        echo "Wrong password";
    }

} else {
    echo "User not found";
}
?>