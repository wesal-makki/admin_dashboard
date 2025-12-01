<?php
include '../db_connect.php';

if (!isset($_GET['case_id'])) {
    echo "<div class='alert alert-danger text-center mt-4'>Case ID is required.</div>";
    exit;
}

$case_id = intval($_GET['case_id']);

$caseQuery = mysqli_query($conn, "SELECT title FROM cases WHERE case_id = $case_id");
$caseData = mysqli_fetch_assoc($caseQuery);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_update'])) {
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);

    $insert = "INSERT INTO progress_updates (case_id, description, date)
               VALUES ('$case_id', '$description', '$date')";
    mysqli_query($conn, $insert);
}

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM progress_updates WHERE update_id = $delete_id");
    header("Location: dashboard.php?page=progress_updates&case_id=$case_id");
    exit;
}

$updates = mysqli_query($conn,
    "SELECT * FROM progress_updates 
     WHERE case_id = $case_id 
     ORDER BY date DESC"
);
?>

<div class="container mt-4">

    <h3 class="text-center mb-4">
        Case Progress — <?= htmlspecialchars($caseData['title']) ?>
    </h3>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Add Progress Update</strong>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Description:</label>
                    <textarea name="description" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Date:</label>
                    <input type="date" name="date" class="form-control" required>
                </div>

                <button type="submit" name="add_update" class="btn btn-primary">Add Update</button>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <strong>Progress History</strong>
        </div>

        <div class="table-responsive">
            <table class="table table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($updates) > 0): ?>
                        <?php while ($u = mysqli_fetch_assoc($updates)): ?>
                            <tr>
                                <td><?= $u['update_id'] ?></td>
                                <td><?= nl2br(htmlspecialchars($u['description'])) ?></td>
                                <td><?= $u['date'] ?></td>
                                <td>
                                    <a href="dashboard.php?page=progress_updates&case_id=<?= $case_id ?>&delete_id=<?= $u['update_id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this update?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-muted">No progress updates yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>