<?php
include '../db_connect.php';

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid Request"
    ]);
    exit;
}

$event_id = $_POST['event_id'];
$full_name = $_POST['full_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$area = $_POST['area'];
$volunteered_before = $_POST['volunteered_before'];

$eventQuery = mysqli_query($conn, "SELECT * FROM events WHERE id='$event_id'");

if (mysqli_num_rows($eventQuery) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Event not found"
    ]);
    exit;
}

$event = mysqli_fetch_assoc($eventQuery);
if ($event['status'] !== "open") {
    echo json_encode([
        "status" => "error",
        "message" => "Event is closed"
    ]);
    exit;
}

$checkDuplicate = mysqli_query($conn, "
    SELECT vr.id
    FROM volunteers v 
    INNER JOIN event_registrations vr ON v.id = vr.volunteer_id
    WHERE v.phone = '$phone' AND vr.event_id = '$event_id'
");

if (mysqli_num_rows($checkDuplicate) > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "You are already registered for this event."
    ]);
    exit;
}


$allowed_areas = $event["allowed_areas"]; 
$allowedList = array_map('trim', explode(",", $allowed_areas));

$isAccepted = in_array($area, $allowedList);

$insertVolunteer = mysqli_query($conn, "
    INSERT INTO volunteers (full_name, phone, email, gender, area, volunteered_before)
    VALUES ('$full_name', '$phone', '$email', '$gender', '$area', '$volunteered_before')
");

$volunteer_id = mysqli_insert_id($conn);

if ($isAccepted) {

    mysqli_query($conn, "
        INSERT INTO event_registrations (event_id, volunteer_id, registration_date, status)
        VALUES ('$event_id', '$volunteer_id', NOW(), 'accepted')
    ");

    echo json_encode([
        "status" => "accepted",
        "message" => "You have been successfully registered for this event!",
        "event_title" => $event['title']
    ]);
    exit;

} else {

    mysqli_query($conn, "
        INSERT INTO event_registrations (event_id, volunteer_id, registration_date, status)
        VALUES ('$event_id', '$volunteer_id', NOW(), 'rejected')
    ");

    echo json_encode([
        "status" => "rejected",
        "message" => "Your area does not match the area of this event."
    ]);
    exit;
}
?>