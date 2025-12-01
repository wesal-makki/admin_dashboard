<?php
include '../db_connect.php';

$statusFilter = $_GET['status'] ?? 'all';

if ($statusFilter == 'all') {
  $sql = "SELECT cases.*, users.full_name FROM cases 
          JOIN users ON cases.user_id = users.user_id 
          ORDER BY cases.case_id DESC";
} else {
  $sql = "SELECT cases.*, users.full_name FROM cases 
          JOIN users ON cases.user_id = users.user_id 
          WHERE cases.status = '$statusFilter'
          ORDER BY cases.case_id DESC";
}

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
  <h2 class="mb-4 text-center">Manage Reported Cases</h2>

  <div class="mb-3 text-end">
    <form method="GET" class="d-inline">
      <input type="hidden" name="page" value="manage_cases">
      <label for="status" class="me-2 fw-bold">Filter by Status:</label>
      <select name="status" id="status" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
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
          <th>Title</th>
          <th>User</th>
          <th>State</th>

          <th>Target</th>

          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody class="text-center">
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $row['case_id'] ?></td>
              <td><?= htmlspecialchars($row['title']) ?></td>
              <td><?= htmlspecialchars($row['full_name']) ?></td>
              <td><?= htmlspecialchars($row['state']) ?></td>

              <td><?= number_format($row['target']) ?> SDG</td>

              <td>
                <span class="badge bg-<?= 
                  $row['status'] == 'Pending' ? 'warning' : 
                  ($row['status'] == 'Approved' ? 'success' : 'danger') 
                ?>">
                  <?= $row['status'] ?>
                </span>
              </td>

              <td>

                <a href="dashboard.php?page=progress_updates&case_id=<?= $row['case_id'] ?>" 
                   class="btn btn-primary btn-sm">
                  Progress
                </a>

                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal<?= $row['case_id'] ?>">
                  Review
                </button>

              </td>
            </tr>

            <div class="modal fade" id="viewModal<?= $row['case_id'] ?>" tabindex="-1">
              <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Case Details - <?= htmlspecialchars($row['title']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>

                  <div class="modal-body">
                    <img src="../<?= htmlspecialchars($row['image']) ?>" class="img-fluid rounded mb-3">
                    <p><strong>Description:</strong> <?= htmlspecialchars($row['description']) ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($row['address']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
                    <p><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?></p>

                    <p><strong>Target Amount:</strong> <?= number_format($row['target']) ?> SDG</p>

                    <?php if ($row['status'] == 'Rejected'): ?>
                      <p class="text-danger"><strong>Rejection Reason:</strong> <?= htmlspecialchars($row['reject_reason']) ?></p>
                    <?php endif; ?>

                    <?php if ($row['status'] == 'Pending'): ?>

                      <hr>
                      <div class="alert alert-secondary">
                        <h5 class="mb-2">Set Target Amount</h5>
                        <form action="approve_case.php" method="POST">
                          <input type="hidden" name="case_id" value="<?= $row['case_id'] ?>">

                          <label class="form-label">Target (SDG):</label>
                          <input type="number" name="target" class="form-control mb-3" required min="1">

                          <button type="submit" class="btn btn-success w-100">Accept Case</button>
                        </form>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="modal-footer">
                    <?php if ($row['status'] == 'Pending'): ?>
                      <button class="btn btn-danger" data-bs-target="#rejectModal<?= $row['case_id'] ?>" data-bs-toggle="modal">
                        Reject
                      </button>
                    <?php endif; ?>

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>

                </div>
              </div>
            </div>

            <div class="modal fade" id="rejectModal<?= $row['case_id'] ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form action="reject_case.php" method="POST">
                    <div class="modal-header bg-danger text-white">
                      <h5 class="modal-title">Reject Case #<?= $row['case_id'] ?></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                      <input type="hidden" name="case_id" value="<?= $row['case_id'] ?>">
                      <label class="form-label">Reason for Rejection:</label>
                      <textarea name="reject_reason" class="form-control" required></textarea>
                    </div>

                    <div class="modal-footer">
                      <button type="submit" class="btn btn-danger">Submit</button>
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>

                  </form>
                </div>
              </div>
            </div>

          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-muted">No cases found.</td></tr>
        <?php endif; ?>
      </tbody>

    </table>
  </div>
</div>