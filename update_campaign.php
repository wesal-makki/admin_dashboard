<?php
include "../db_connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $camp_id = $_POST['camp_id'];
    $title   = $_POST['title'];
    $description = $_POST['description'];
    $target  = $_POST['target'];
    $status  = $_POST['status'];

    $oldData = $conn->query("SELECT image FROM campaigns WHERE camp_id='$camp_id'");
    $oldRow = $oldData->fetch_assoc();
    $oldImage = $oldRow['image'];

    $newImagePath = $oldImage;

    if (!empty($_FILES['image']['name'])) {

        $imageName = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        $uploadPath = "../uploads/campaigns/" . $imageName;
        $dbPath = "uploads/campaigns/" . $imageName;

        if (move_uploaded_file($tmp, $uploadPath)) {

            if (!empty($oldImage) && file_exists("../" . $oldImage)) {
                unlink("../" . $oldImage);
            }

            $newImagePath = $dbPath;
        }
    }

    $update = "
        UPDATE campaigns 
        SET 
            title='$title',
            description='$description',
            target='$target',
            status='$status',
            image='$newImagePath'
        WHERE camp_id='$camp_id'
    ";

    if ($conn->query($update)) {
        header("Location: dashboard.php?page=manage_campaigns&success=1");
        exit;
    } else {
        echo "Error updating campaign: " . $conn->error;
    }
}
?>