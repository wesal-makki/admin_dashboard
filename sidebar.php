<?php
$role = $_SESSION['admin_role'] ?? '';
?>

<div class="border-end bg-white" id="sidebar-wrapper">
  <div class="sidebar-heading border-bottom bg-light text-center py-3">
    <img src="images/logo.png" alt="SWCO" style="height:40px;"><br>
    <small class="text-muted">Sudan We Care</small>
  </div>

  <div class="list-group list-group-flush">

    
    <a href="dashboard.php?page=dashboard" class="list-group-item list-group-item-action list-group-item-light p-3">
      <i class="fa fa-tachometer-alt me-2"></i> Dashboard
    </a>

    
    <a href="dashboard.php?page=manage_cases" class="list-group-item list-group-item-action list-group-item-light p-3">
      <i class="fa fa-inbox me-2"></i> Manage Cases
    </a>

    
    <?php if ($role == 'coordinator'): ?>
        <a href="dashboard.php?page=manage_campaigns" class="list-group-item list-group-item-action list-group-item-light p-3">
          <i class="fa fa-bullhorn me-2"></i> Manage Campaigns
        </a>

        <a href="dashboard.php?page=manage_donations" class="list-group-item list-group-item-action list-group-item-light p-3">
          <i class="fa fa-dollar-sign me-2"></i> Donations
        </a>

        <a href="dashboard.php?page=volunteers" class="list-group-item list-group-item-action list-group-item-light p-3">
          <i class="fa fa-users me-2"></i> Volunteers
        </a>

        <a href="dashboard.php?page=feedback" class="list-group-item list-group-item-action list-group-item-light p-3">
          <i class="fa fa-comments me-2"></i> Feedback
        </a>
    <?php endif; ?>

    
    <a href="dashboard.php?page=reports" class="list-group-item list-group-item-action list-group-item-light p-3">
      <i class="fa fa-chart-line me-2"></i> Reports
    </a>

    <a href="logout_admin.php" class="list-group-item list-group-item-action list-group-item-light p-3 text-danger">
      <i class="fa fa-sign-out-alt me-2"></i> Logout
    </a>
  </div>
</div>