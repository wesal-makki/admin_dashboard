<?php
include '../db_connect.php';

$sql = "SELECT * FROM feedback ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <h2 class="mb-4 text-center">All Feedback</h2>

    <div class="table-responsive shadow rounded p-3 bg-white">
        <table class="table table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>Feedback ID</th>
                    <th>User ID</th>
                    <th>Comment</th>
                    <th>Join Again</th>
                    <th>Created At</th>
                </tr>
            </thead>

            <tbody class="text-center">
                <?php
                if (mysqli_num_rows($result) > 0):
                    while ($fb = mysqli_fetch_assoc($result)):
                ?>
                        <tr>
                            <td><?= $fb['feedback_id'] ?></td>
                            <td><?= $fb['user_id'] ?></td>
                            <td><?= htmlspecialchars($fb['comment']) ?></td>
                            <td><?= $fb['join_again'] ?></td>
                            <td><?= $fb['created_at'] ?></td>
                        </tr>
                <?php
                    endwhile;
                else:
                ?>
                    <tr>
                        <td colspan="5" class="text-muted">No feedback available</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>