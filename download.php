<?php
include 'includes/auth.php';
include 'db.php';
include 'includes/logger.php';

$id = $_GET['id'];

$q = mysqli_query($conn, "
SELECT files.file_path FROM files
JOIN thesis ON files.thesis_id = thesis.id
WHERE thesis.id='$id'
");
$f = mysqli_fetch_assoc($q);

logActivity($conn, $_SESSION['user_id'], "Downloaded thesis ID $id");

header("Content-Disposition: attachment; filename=".$f['file_path']);
readfile("uploads/theses/".$f['file_path']);
?>