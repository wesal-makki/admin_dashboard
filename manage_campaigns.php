<?php
include '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $target = $_POST['target'];

    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    $upload_path = "../uploads/campaigns/" . $image;
    $db_image_path = "uploads/campaigns/" . $image;

    if (move_uploaded_file($image_tmp, $upload_path)) {
        $sql = "INSERT INTO campaigns (title, description, image, target, status, created_at)
                VALUES ('$title', '$description', '$db_image_path', '$target', 'active', NOW())";
        $conn->query($sql);
    }
}
?>

<div class="container mt-4">

    <h2 class="text-center mb-4">Manage Campaigns</h2>

    <div class="text-end mb-3">
        <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addCampaignForm">
            + Add New Campaign
        </button>
    </div>

    <div id="addCampaignForm" class="collapse mb-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Upload New Campaign</h5>
            </div>

            <div class="card-body">

                <form action="?page=manage_campaigns" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">Title:</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description:</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Target Amount (SDG):</label>
                        <input type="number" step="0.01" name="target" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Campaign Image:</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Upload Campaign</button>

                </form>

            </div>
        </div>
    </div>

    <div class="table-responsive shadow rounded">
        <table class="table table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Target</th>
                    <th>Collected</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM campaigns ORDER BY camp_id DESC");

                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):

                        $campId = $row['camp_id'];
                        $donResult = $conn->query("SELECT SUM(amount) AS total_collected 
                                                   FROM donations 
                                                   WHERE camp_id='$campId' AND status='Approved'");
                        $donRow = $donResult->fetch_assoc();
                        $collected = floatval($donRow['total_collected'] ?? 0);
                ?>
                    <tr>
                        <td><?= $row['camp_id']; ?></td>
                        <td><?= htmlspecialchars($row['title']); ?></td>
                        <td><?= number_format($row['target']); ?> SDG</td>
                        <td><?= number_format($collected); ?> SDG</td>
                        <td>
                            <span class="badge bg-<?= $row['status'] == 'active' ? 'success' : 'secondary' ?>">
                                <?= htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td><?= date("Y-m-d H:i", strtotime($row['created_at'])); ?></td>

                        <td>
                            <button 
                                class="btn btn-info btn-sm editBtn"
                                data-id="<?= $row['camp_id']; ?>"
                                data-title="<?= htmlspecialchars($row['title']); ?>"
                                data-description="<?= htmlspecialchars($row['description']); ?>"
                                data-target="<?= $row['target']; ?>"
                                data-status="<?= htmlspecialchars($row['status']); ?>"
                                data-image="<?= $row['image']; ?>"
                            >
                                Edit
                            </button>

                            <a href="delete_campaign.php?camp_id=<?= $row['camp_id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this campaign?');">Delete</a>
                        </td>

                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="7" class="text-muted">No campaigns found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

</div>

<div class="modal fade" id="editCampaignModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <form action="update_campaign.php" method="POST" enctype="multipart/form-data">
        
        <div class="modal-header bg-info text-white">
            <h5 class="modal-title">Edit Campaign</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <input type="hidden" name="camp_id" id="edit_id">

            <div class="mb-3">
                <label class="form-label">Title:</label>
                <input type="text" name="title" id="edit_title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description:</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Target Amount (SDG):</label>
                <input type="number" name="target" id="edit_target" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Campaign Image:</label>
                <input type="file" name="new_image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label">Status:</label>
                <select name="status" id="edit_status" class="form-control">
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-success w-100">Save Changes</button>
        </div>

      </form>
    </div>
  </div>
</div>

<script>
document.querySelectorAll(".editBtn").forEach(btn => {
    btn.addEventListener("click", function () {

        document.getElementById("edit_id").value = this.dataset.id;
        document.getElementById("edit_title").value = this.dataset.title;
        document.getElementById("edit_description").value = this.dataset.description;
        document.getElementById("edit_target").value = this.dataset.target;
        document.getElementById("edit_status").value = this.dataset.status;

        let modal = new bootstrap.Modal(document.getElementById("editCampaignModal"));
        modal.show();
    });
});
</script>