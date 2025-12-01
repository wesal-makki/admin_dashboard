<?php
include '../db_connect.php';

$total_campaigns = $conn->query("SELECT COUNT(*) AS total FROM campaigns")->fetch_assoc()['total'];
$active_campaigns = $conn->query("SELECT COUNT(*) AS total FROM campaigns WHERE status='active'")->fetch_assoc()['total'];
$completed_campaigns = $conn->query("SELECT COUNT(*) AS total FROM campaigns WHERE status='completed'")->fetch_assoc()['total'];

$campaigns_donations = $conn->query("
    SELECT SUM(d.amount) AS total
    FROM donations d
    WHERE d.camp_id IS NOT NULL AND d.status='Approved'
")->fetch_assoc()['total'] ?? 0;

$total_cases = $conn->query("SELECT COUNT(*) AS total FROM cases")->fetch_assoc()['total'];
$pending_cases = $conn->query("SELECT COUNT(*) AS total FROM cases WHERE status='pending'")->fetch_assoc()['total'];
$approved_cases = $conn->query("SELECT COUNT(*) AS total FROM cases WHERE status='approved'")->fetch_assoc()['total'];
$rejected_cases = $conn->query("SELECT COUNT(*) AS total FROM cases WHERE status='rejected'")->fetch_assoc()['total'];

$cases_donations = $conn->query("
    SELECT SUM(d.amount) AS total
    FROM donations d
    WHERE d.case_id IS NOT NULL AND d.status='Approved'
")->fetch_assoc()['total'] ?? 0;

$completed_cases_res = $conn->query("
    SELECT * FROM cases 
    WHERE status ='Approved' AND target > 0 AND target <= (SELECT IFNULL(SUM(amount),0) FROM donations WHERE case_id = cases.case_id AND status='Approved')
");

$no_donation_cases = $conn->query("
    SELECT * FROM cases 
    WHERE (SELECT COUNT(*) FROM donations WHERE case_id = cases.case_id) = 0
");

$total_donations = $conn->query("SELECT SUM(amount) AS total FROM donations WHERE status='Approved'")
    ->fetch_assoc()['total'] ?? 0;

$avg_donation = $conn->query("SELECT AVG(amount) AS avg FROM donations WHERE status='Approved'")
    ->fetch_assoc()['avg'] ?? 0;

$donations_month = $conn->query("
    SELECT COUNT(*) AS total 
    FROM donations 
    WHERE MONTH(transfer_date)=MONTH(CURRENT_DATE())
    AND YEAR(transfer_date)=YEAR(CURRENT_DATE())
    AND status='Approved'
")->fetch_assoc()['total'];

$top_donors = $conn->query("
    SELECT users.full_name, SUM(donations.amount) AS total
    FROM donations 
    JOIN users ON donations.user_id = users.user_id
    WHERE donations.status='Approved'
    GROUP BY donations.user_id
    ORDER BY total DESC
    LIMIT 5
");

$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$donors_count = $conn->query("SELECT COUNT(*) AS total FROM users WHERE donor=1")->fetch_assoc()['total'];
$affected_count = $conn->query("SELECT COUNT(*) AS total FROM users WHERE affected=1")->fetch_assoc()['total'];



?>

<div class="container mt-4">

    <h2 class="text-center mb-4">System Reports</h2>

    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
        <?php if ($role == 'coordinator'): ?>
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#campaigns">Campaigns</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#cases">Cases</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#donations">Donations</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#users">Users</a></li>
        <?php endif; ?>
        
          <!-- officer + coordinator -->
    <li class="nav-item">
        <a class="nav-link <?= ($role == 'officer') ? 'active' : '' ?>" data-bs-toggle="tab" href="#cases">Cases</a>

    </li>

    </ul>

    <div class="tab-content">

        <?php if ($role == 'coordinator'): ?>

        <div class="tab-pane fade show active" id="campaigns">

            <div class="row text-center mb-4">

                <div class="col-md-3">
                    <div class="card shadow p-3">
                        <h5>Total Campaigns</h5>
                        <h3><?= $total_campaigns ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow p-3">
                        <h5>Active</h5>
                        <h3><?= $active_campaigns ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow p-3">
                        <h5>Completed</h5>
                        <h3><?= $completed_campaigns ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow p-3">
                        <h5>Total Donations</h5>
                        <h3><?= number_format($campaigns_donations) ?> SDG</h3>
                    </div>
                </div>

            </div>

            <h4 class="mt-4">Campaign Progress</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th>Target</th>
                        <th>Collected</th>
                        <th>Progress</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $camp_list = $conn->query("SELECT * FROM campaigns");
                while ($c = $camp_list->fetch_assoc()):
                    $cid = $c['camp_id'];

                    $col = $conn->query("
                        SELECT SUM(amount) AS total 
                        FROM donations 
                        WHERE camp_id='$cid' AND status='Approved'
                    ")->fetch_assoc()['total'] ?? 0;

                    $progress = ($col / $c['target']) * 100;
                ?>
                    <tr>
                        <td><?= $c['title'] ?></td>
                        <td><?= number_format($c['target']) ?></td>
                        <td><?= number_format($col) ?></td>
                        <td><?= number_format($progress, 1) ?>%</td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="tab-pane fade" id="donations">

            <div class="row text-center mb-4">

                <div class="col-md-4"><div class="card shadow p-3"><h5>Total Donations</h5><h3><?= number_format($total_donations) ?> SDG</h3></div></div>
                <div class="col-md-4"><div class="card shadow p-3"><h5>Average Donation</h5><h3><?= number_format($avg_donation, 2) ?> SDG</h3></div></div>
                <div class="col-md-4"><div class="card shadow p-3"><h5>Donations This Month</h5><h3><?= $donations_month ?></h3></div></div>

            </div>

            <h4 class="mt-4">Top Donors</h4>

            <table class="table table-striped">
                <tr><th>Name</th><th>Total Donated</th></tr>
                <?php while ($td = $top_donors->fetch_assoc()): ?>
                <tr>
                    <td><?= $td['full_name'] ?></td>
                    <td><?= number_format($td['total']) ?> SDG</td>
                </tr>
                <?php endwhile; ?>
            </table>

        </div>

        <div class="tab-pane fade" id="users">

            <div class="row text-center mb-4">

                <div class="col-md-3"><div class="card shadow p-3"><h5>Total Users</h5><h3><?= $total_users ?></h3></div></div>
                <div class="col-md-3"><div class="card shadow p-3"><h5>Donors</h5><h3><?= $donors_count ?></h3></div></div>
                <div class="col-md-3"><div class="card shadow p-3"><h5>Affected</h5><h3><?= $affected_count ?></h3></div></div>
              

            </div>

        </div>

        <?php endif; ?>

        <div class="tab-pane fade <?= ($role == 'officer') ? 'show active' : '' ?>" id="cases">

            <div class="row text-center mb-4">

                <div class="col-md-3"><div class="card shadow p-3"><h5>Total Cases</h5><h3><?= $total_cases ?></h3></div></div>
                <div class="col-md-3"><div class="card shadow p-3"><h5>Pending</h5><h3><?= $pending_cases ?></h3></div></div>
                <div class="col-md-3"><div class="card shadow p-3"><h5>Approved</h5><h3><?= $approved_cases ?></h3></div></div>
                <div class="col-md-3"><div class="card shadow p-3"><h5>Rejected</h5><h3><?= $rejected_cases ?></h3></div></div>

            </div>

            <h4 class="mt-4">Cases Donation Summary</h4>

            <div class="card shadow p-3 mb-3">
                <h5>Total Donations for Cases: <?= number_format($cases_donations) ?> SDG</h5>
            </div>

            <h4 class="mt-4">Completed Cases</h4>
            <table class="table table-bordered">
                <tr><th>Title</th><th>Target</th><th>Status</th></tr>
                <?php while ($cc = $completed_cases_res->fetch_assoc()): ?>
                <tr>
                    <td><?= $cc['title'] ?></td>
                    <td><?= number_format($cc['target']) ?></td>
                    <td>Completed</td>
                </tr>
                <?php endwhile; ?>
            </table>

            <h4 class="mt-4">Cases Without Donations</h4>
            <table class="table table-bordered">
                <tr><th>Title</th><th>Status</th></tr>
                <?php while ($nc = $no_donation_cases->fetch_assoc()): ?>
                <tr>
                    <td><?= $nc['title'] ?></td>
                    <td><?= $nc['status'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>

        </div>

    </div>

</div>