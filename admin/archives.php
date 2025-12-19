<?php
session_start();
include '../includes/auth.php';
include '../db.php';
include '../includes/logger.php';

if ($_SESSION['role'] != 'admin') exit("Access denied");

$admin_id = $_SESSION['user_id'];

$q = mysqli_query($conn, "
    SELECT thesis.*, users.name AS author, files.file_path
    FROM thesis
    JOIN users ON thesis.user_id = users.id
    LEFT JOIN files ON thesis.id = files.thesis_id
    ORDER BY thesis.created_at DESC
"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Archives / Theses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">

    <h2 class="mb-4">Archives / Theses</h2>

    <a href="users.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <div class="row">
        <?php while($t = mysqli_fetch_assoc($q)): ?>
            <?php
                // Map status values to human-readable text
                $status_text = '';
                $status_class = 'text-secondary'; // default color

                switch(strtolower($t['status'])) {
                    case 'approved':
                    case '1':
                        $status_text = 'Approved';
                        $status_class = 'text-success';
                        break;
                    case 'rejected':
                    case '2':
                        $status_text = 'Rejected';
                        $status_class = 'text-danger';
                        break;
                    default:
                        $status_text = 'Pending';
                        $status_class = 'text-warning';
                }
            ?>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($t['title']) ?></h5>
                        <p class="card-text"><b>Author:</b> <?= htmlspecialchars($t['author']) ?></p>
                        <p class="card-text"><b>Status:</b> <span class="<?= $status_class ?>"><?= $status_text ?></span></p>
                        <?php if(!empty($t['file_path'])): ?>
                            <a href="../uploads/theses/<?= htmlspecialchars($t['file_path']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">📄 Download</a>
                        <?php else: ?>
                            <span class="text-danger">No file uploaded</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
