<?php
include '../db_connect.php';

$statusFilter = $_GET['status'] ?? 'all';

if ($statusFilter == 'all') {
    $sql = "SELECT donations.*, users.full_name, 
            cases.title AS case_title, 
            campaigns.title AS camp_title
            FROM donations 
            JOIN users ON donations.user_id = users.user_id 
            LEFT JOIN cases ON donations.case_id = cases.case_id
            LEFT JOIN campaigns ON donations.camp_id = campaigns.camp_id
            ORDER BY donations.donation_id DESC";
} else {
    $sql = "SELECT donations.*, users.full_name,
            cases.title AS case_title, 
            campaigns.title AS camp_title
            FROM donations 
            JOIN users ON donations.user_id = users.user_id 
            LEFT JOIN cases ON donations.case_id = cases.case_id
            LEFT JOIN campaigns ON donations.camp_id = campaigns.camp_id
            WHERE donations.status = '$statusFilter'
            ORDER BY donations.donation_id DESC";
}

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <h2 class="mb-4 text-center">Manage Donations</h2>

    <div class="mb-3 text-end">
        <form method="GET" class="d-inline">
            <input type="hidden" name="page" value="manage_donations">
            <label class="me-2 fw-bold">Filter by Status:</label>
            <select name="status" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
                <option value="all" <?= $statusFilter == 'all' ? 'selected' : '' ?>>All</option>
                <option value="Pending" <?= $statusFilter == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Approved" <?= $statusFilter == 'Approved' ? 'selected' : '' ?>>Approved</option>
                <option value="Rejected" <?= $statusFilter == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </form>
    </div>

    <div class="table-responsive shadow rounded">
        <table class="table table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Case</th>
                    <th>Campaign</th>
                    <th>Amount</th>
                    <th>Receipt</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody class="text-center">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php $receiptPath = "../" . $row['receipt']; ?>

                        <tr>
                            <td><?= $row['donation_id'] ?></td>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= htmlspecialchars($row['case_title']??'-') ?></td>
                            <td><?= htmlspecialchars($row['camp_title']??'-') ?></td>
                            <td><?= $row['amount'] ?> SDG</td>

                            <td>
                                <img src="<?= $receiptPath ?>" 
                                     alt="Receipt" 
                                     style="height:50px;cursor:pointer" 
                                     data-bs-toggle="modal" 
                                     data-bs-target="#receiptModal<?= $row['donation_id'] ?>">
                            </td>

                            <td>
                                <span class="badge bg-<?= 
                                    $row['status'] == 'Pending' ? 'warning' : 
                                    ($row['status'] == 'Approved' ? 'success' : 'danger') 
                                ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn btn-info btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewModal<?= $row['donation_id'] ?>">
                                    Review
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="receiptModal<?= $row['donation_id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <img src="<?= $receiptPath ?>" class="img-fluid rounded">
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="viewModal<?= $row['donation_id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Donation Details #<?= $row['donation_id'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <p><strong>User:</strong> <?= htmlspecialchars($row['full_name']) ?></p>
                                        <p><strong>Case ID:</strong> <?= $row['case_id'] ?></p>
                                        <p><strong>Campaign ID:</strong> <?= $row['camp_id'] ?></p>
                                        <p><strong>Amount:</strong> <?= $row['amount'] ?> SDG</p>
                                        <p><strong>Transaction ID:</strong> <?= htmlspecialchars($row['transaction_id']) ?></p>
                                        <p><strong>Date:</strong> <?= $row['transfer_date'] ?></p>

                                        <p class="mt-3"><strong>Receipt:</strong></p>
                                        <img src="<?= $receiptPath ?>" class="img-fluid rounded shadow">

                                        <?php if($row['status'] == 'Rejected' && !empty($row['reject_reason'])): ?>
                                            <p class="mt-3">
                                              <p class="text-danger"><strong>Rejection Reason:</strong> <?= htmlspecialchars($row['reject_reason']) ?></p>
                                        <?php endif; ?>
                                    </div>

                                    <div class="modal-footer">
                                        <?php if ($row['status'] == 'Pending'): ?>
                                            <form action="approve_donation.php" method="POST" class="d-inline">
                                                <input type="hidden" name="donation_id" value="<?= $row['donation_id'] ?>">
                                                <button type="submit" class="btn btn-success">Accept</button>
                                            </form>

                                            <button class="btn btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#rejectModal<?= $row['donation_id'] ?>">
                                                Reject
                                            </button>
                                        <?php endif; ?>

                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="rejectModal<?= $row['donation_id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="reject_donation.php" method="POST">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Reject Donation #<?= $row['donation_id'] ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <input type="hidden" name="donation_id" value="<?= $row['donation_id'] ?>">
                                            <label class="form-label">Reason for Rejection:</label>
                                            <textarea name="reject_reason" class="form-control" required></textarea>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-danger">Submit</button>
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-muted">No donations found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>