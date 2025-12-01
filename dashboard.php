<?php
session_start();
include 'auth_check.php';
include 'header.php';    
include 'sidebar.php';

$page = $_GET['page'] ?? 'dashboard';

echo '<div class="container mt-4">';

switch($page){
    case 'manage_cases':
        include 'manage_cases.php';
        break;
    case 'manage_campaigns':
        include 'manage_campaigns.php';
        break;
    case 'manage_donations':
        include 'manage_donations.php';
        break;
    case 'volunteers':
        include 'add_event_admin.php';
        break;
    case 'reports':
        include 'reports.php';
        break;
    case 'feedback':
        include 'admin_feedbacks.php';
        break;
    case 'progress_updates':
        include 'progress_updates.php';
        break;
    case 'view_event_volunteers':
        include 'view_event_volunteers.php';
        break;
    default:
        echo '<h2 class="text-center">SWCO Admin Panel</h2>';
        break;
}

echo '</div>';

include 'footer.php';
?>