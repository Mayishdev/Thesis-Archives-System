<?php
include '../includes/auth.php';
include '../db.php';

include '../includes/logger.php';

if (isset($_GET['log'])) {
    logActivity($conn, $_SESSION['user_id'], "Exported thesis report");
}

if ($_SESSION['role'] != 'admin') exit;

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=approved_theses.csv");

$output = fopen("php://output", "w");

fputcsv($output, [
    'Title', 'Author', 'Adviser', 'Department', 'Status', 'Date'
]);

$q = mysqli_query($conn, "
SELECT thesis.title, users.name, thesis.adviser,
departments.name AS department, thesis.status, thesis.created_at
FROM thesis
JOIN users ON thesis.user_id = users.id
LEFT JOIN departments ON thesis.department_id = departments.id
WHERE thesis.status='Approved'
");

while ($row = mysqli_fetch_assoc($q)) {
    fputcsv($output, $row);
}

fclose($output);
exit;
?>