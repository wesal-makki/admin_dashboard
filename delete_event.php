<?php
include "../db_connect.php";

$id = $_POST['id'] ?? '';

if(!$id){
    echo json_encode(["message"=>"Missing event ID"]);
    exit;
}

$sql = "DELETE FROM events WHERE id=$id";

if(mysqli_query($conn, $sql)){
    echo json_encode(["message"=>"Event deleted successfully"]);
} else {
    echo json_encode(["message"=>"Error deleting event"]);
}

mysqli_close($conn);
?>