<?php
include '../db_connect.php';
$message = "";

// Add event
if (isset($_POST['add_event'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $status = $_POST['status'];
    $allowed_areas = $_POST['allowed_areas'];

    $sql = "INSERT INTO events (title, description, date, location, status, allowed_areas)
            VALUES ('$title', '$description', '$date', '$location', '$status', '$allowed_areas')";
    if (mysqli_query($conn, $sql)) {
        $message = "Event added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Edit event
if (isset($_POST['edit_event'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $status = $_POST['status'];
    $allowed_areas = $_POST['allowed_areas'];

    $sql = "UPDATE events SET title='$title', description='$description', date='$date',
            location='$location', status='$status', allowed_areas='$allowed_areas'
            WHERE id='$id'";
    if (mysqli_query($conn, $sql)) {
        $message = "Event updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Delete event
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM events WHERE id='$id'";
    if (mysqli_query($conn, $sql)) {
        $message = "Event deleted successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

$events_query = mysqli_query($conn, "SELECT * FROM events ORDER BY date ASC");
?>

<div class="container mt-4">

    <h2 class="text-center mb-4">Manage Volunteers Events</h2>

    <?php if ($message != "") { ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
    <?php } ?>

    <!-- زر إظهار الفورم -->
    <div class="text-end mb-3">
        <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addEventForm">
            + Add New Event
        </button>
    </div>

    <!-- فورم إضافة/تعديل حدث -->
    <div id="addEventForm" class="collapse mb-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add / Edit Event</h5>
            </div>

            <div class="card-body">

                <form method="post">

                    <input type="hidden" name="id" id="event_id">

                    <div class="mb-3">
                        <label class="form-label">Title:</label>
                        <input class="form-control" type="text" name="title" id="title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description:</label>
                        <input class="form-control" type="text" name="description" id="description" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date:</label>
                        <input class="form-control" type="date" name="date" id="date" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Location:</label>
                        <input class="form-control" type="text" name="location" id="location" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status:</label>
                        <select class="form-control" name="status" id="status" required>
                            <option value="open">Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Allowed Areas:</label>
                        <input class="form-control" type="text" name="allowed_areas" id="allowed_areas" required>
                    </div>

                    <button type="submit" name="add_event" class="btn btn-success w-100 mb-2">Add Event</button>
                    <button type="submit" name="edit_event" class="btn btn-warning w-100">Save Changes</button>

                </form>

            </div>
        </div>
    </div>

    <!-- جدول الأحداث بنفس تصميم الحملات -->
    <div class="table-responsive shadow rounded">
        <table class="table table-striped align-middle text-center">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Allowed Areas</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($row = mysqli_fetch_assoc($events_query)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['title']); ?></td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td><?= $row['date']; ?></td>
                    <td><?= htmlspecialchars($row['location']); ?></td>

                    <td>
                        <span class="badge bg-<?= $row['status'] == 'open' ? 'success' : 'danger' ?>">
                            <?= htmlspecialchars($row['status']); ?>
                        </span>
                    </td>

                    <td><?= htmlspecialchars($row['allowed_areas']); ?></td>

                    <td>
                        <button 
                            class="btn btn-info btn-sm"
                            onclick='fillForm(<?= json_encode($row); ?>); 
                                     document.getElementById("addEventForm").classList.add("show");'
                        >
                            Edit
                        </button>

                        <a href="?delete=<?= $row['id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this event?')">
                            Delete
                        </a>

                        <a href="dashboard.php?page=view_event_volunteers&event_id=<?= $row['id']?>"
                           class="btn btn-primary btn-sm">
                           Volunteers
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>

</div>

<script>
function fillForm(event) {
    document.getElementById('event_id').value = event.id;
    document.getElementById('title').value = event.title;
    document.getElementById('description').value = event.description;
    document.getElementById('date').value = event.date;
    document.getElementById('location').value = event.location;
    document.getElementById('status').value = event.status;
    document.getElementById('allowed_areas').value = event.allowed_areas;
}
</script>