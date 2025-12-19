<?php
session_start();
include '../db.php';
include '../includes/auth.php';

if ($_SESSION['role'] != 'student') {
    exit("Access denied");
}

$student_id = $_SESSION['user_id'];

$q = mysqli_query($conn, "
    SELECT thesis.*, departments.name AS department_name, files.file_path
    FROM thesis
    LEFT JOIN departments ON thesis.department_id = departments.id
    LEFT JOIN files ON thesis.id = files.thesis_id
    WHERE thesis.user_id='$student_id'
    ORDER BY thesis.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Panel - My Thesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="mb-4">
        <a href="upload_thesis.php" class="btn btn-success">Upload New Thesis</a>
    </div>

    <h3>My Theses</h3>

    <?php if (mysqli_num_rows($q) == 0): ?>
        <div class="alert alert-info">You have not uploaded any thesis yet.</div>
    <?php else: ?>
        <div class="row">
            <?php while ($row = mysqli_fetch_assoc($q)): ?>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                            <p class="card-text"><b>Department:</b> <?= htmlspecialchars($row['department_name']) ?></p>
                            <p class="card-text"><b>Adviser:</b> <?= htmlspecialchars($row['adviser']) ?></p>
                            <p class="card-text">
                                <b>Status:</b>
                                <?php 
                                    $status_color = $row['status'] == 'Approved' ? 'green' : ($row['status'] == 'Rejected' ? 'red' : 'orange');
                                    echo "<span style='color:$status_color;'>{$row['status']}</span>";
                                ?>
                            </p>
                            <?php if ($row['file_path']): ?>
                                <a href="../uploads/theses/<?= $row['file_path'] ?>" target="_blank" class="btn btn-outline-primary btn-sm">Download Thesis</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
