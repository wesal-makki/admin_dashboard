<?php
include "../db_connect.php";

$id = $_POST['id'] ?? '';
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$date = $_POST['date'] ?? '';
$location = $_POST['location'] ?? '';
$status = $_POST['status'] ?? 'open';
$allowed_areas = $_POST['allowed_areas'] ?? '';

if(!$id || !$title || !$description || !$date || !$location){
    echo json_encode(["message"=>"Missing required fields"]);
    exit;
}

$sql = "UPDATE events SET title='$title', description='$description', date='$date', location='$location', status='$status', allowed_areas='$allowed_areas' WHERE id=$id";

if(mysqli_query($conn, $sql)){
    echo json_encode(["message"=>"Event updated successfully"]);
} else {
    echo json_encode(["message"=>"Error updating event"]);
}

mysqli_close($conn);
?>