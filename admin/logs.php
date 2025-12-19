<?php
session_start();
include '../includes/auth.php';
include '../db.php';
include '../includes/logger.php';

if ($_SESSION['role'] != 'admin') exit("Access denied");

$admin_id = $_SESSION['user_id'];

$q = mysqli_query($conn, "
    SELECT activity_logs.*, users.name AS user_name
    FROM activity_logs
    LEFT JOIN users ON activity_logs.user_id = users.id
    ORDER BY activity_logs.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Activity Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">

    <h2 class="mb-4">Activity Logs</h2>

    <a href="users.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Date/Time</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=1; while($log = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($log['user_name'] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($log['action']) ?></td>
                    <td><?= $log['created_at'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
