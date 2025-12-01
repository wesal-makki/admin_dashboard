<?php
include '../db_connect.php';

if (!isset($_GET['event_id'])) {
    echo "<div class='alert alert-danger'>Event ID not specified.</div>";
    exit;
}

$event_id = intval($_GET['event_id']);

$event_query = mysqli_query($conn, "SELECT title FROM events WHERE id='$event_id'");
if (mysqli_num_rows($event_query) == 0) {
    echo "<div class='alert alert-danger'>Event not found.</div>";
    exit;
}
$event = mysqli_fetch_assoc($event_query);

$volunteers_query = mysqli_query($conn, "
    SELECT v.full_name, v.phone, v.email, v.gender, v.area, v.volunteered_before, er.status, er.registration_date
    FROM volunteers v
    JOIN event_registrations er ON v.id = er.volunteer_id
    WHERE er.event_id = '$event_id'
    ORDER BY er.registration_date ASC
");
?>

<div class="container mt-4">

    <h2 class="mb-4 text-center">Volunteers for "<?php echo htmlspecialchars($event['title']); ?>"</h2>

    <div class="text-end mb-3">
        <a href="dashboard.php?page=add_event_admin" class="btn btn-secondary btn-sm">Back to Events</a>
    </div>

    <div class="table-responsive shadow rounded">
        <?php if (mysqli_num_rows($volunteers_query) == 0): ?>
            <div class="alert alert-info text-center">No volunteers registered yet for this event.</div>
        <?php else: ?>

        <table class="table table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Area</th>
                    <th>Volunteered Before</th>
                    <th>Registration Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody class="text-center">
                <?php while ($row = mysqli_fetch_assoc($volunteers_query)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['gender']) ?></td>
                        <td><?= htmlspecialchars($row['area']) ?></td>
                        <td><?= htmlspecialchars($row['volunteered_before']) ?></td>
                        <td><?= htmlspecialchars($row['registration_date']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php endif; ?>
    </div>
</div>