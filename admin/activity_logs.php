<?php
include '../includes/auth.php';
include '../db.php';

if ($_SESSION['role'] != 'admin') exit;

$q = mysqli_query($conn, "
SELECT activity_logs.*, users.name
FROM activity_logs
JOIN users ON activity_logs.user_id = users.id
ORDER BY log_time DESC
");

while ($row = mysqli_fetch_assoc($q)) {
    echo "<p>
    {$row['log_time']} - <b>{$row['name']}</b>: {$row['action']}
    </p>";
}
?>