<?php
session_start();
include '../includes/auth.php';
include '../db.php';
include '../includes/logger.php';

if ($_SESSION['role'] != 'admin') exit("Access denied");

$admin_id = $_SESSION['user_id'];

// Handle decision submission
if (isset($_POST['decision_submit'])) {
    $thesis_id = $_POST['thesis_id'] ?? null;
    $decision = $_POST['decision'] ?? null;
    $comments = mysqli_real_escape_string($conn, $_POST['comments'] ?? '');

    if ($thesis_id && $decision) {
        mysqli_query($conn, "
            UPDATE thesis
            SET status='$decision'
            WHERE id='$thesis_id'
        ");
        logActivity($conn, $admin_id, "Admin $decision thesis ID $thesis_id. Comments: $comments");
        $success = "Thesis ID $thesis_id $decision successfully!";
    } else {
        $error = "Error: Thesis ID or decision missing!";
    }
}

// Fetch all theses
$theses = mysqli_query($conn, "
    SELECT thesis.*, users.name AS author, files.file_path, departments.name AS department
    FROM thesis
    JOIN users ON thesis.user_id = users.id
    LEFT JOIN files ON thesis.id = files.thesis_id
    LEFT JOIN departments ON thesis.department_id = departments.id
    ORDER BY 
        CASE WHEN thesis.status='Pending' THEN 1
             WHEN thesis.status='Approved' THEN 2
             WHEN thesis.status='Rejected' THEN 3
        END ASC, thesis.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Approve/Reject Thesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">

    <h2 class="mb-4">Manage Theses</h2>
    <a href="users.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php while ($t = mysqli_fetch_assoc($theses)): ?>
        <div class="card mb-4 border-<?= $t['status']=='Approved' ? 'success' : ($t['status']=='Rejected' ? 'danger' : 'warning') ?>">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($t['title']) ?></h5>
                <p class="card-text"><b>Author:</b> <?= htmlspecialchars($t['author']) ?></p>
                <p class="card-text"><b>Department:</b> <?= htmlspecialchars($t['department'] ?? 'N/A') ?></p>
                <p class="card-text"><b>Abstract:</b> <?= htmlspecialchars($t['abstract']) ?></p>
                <p class="card-text"><b>Keywords:</b> <?= htmlspecialchars($t['keywords']) ?></p>
                <p class="card-text"><b>Status:</b> 
                    <span class="fw-bold text-<?= $t['status']=='Approved' ? 'success' : ($t['status']=='Rejected' ? 'danger' : 'warning') ?>">
                        <?= $t['status'] ?>
                    </span>
                </p>

                <?php if(!empty($t['file_path'])): ?>
                    <a href="../uploads/theses/<?= htmlspecialchars($t['file_path']) ?>" target="_blank" class="btn btn-outline-primary btn-sm mb-2">📄 Download Thesis</a>
                <?php else: ?>
                    <span class="text-danger mb-2 d-block">No file uploaded</span>
                <?php endif; ?>

                <?php if($t['status'] == 'Pending'): ?>
                <form method="POST" class="row g-2 align-items-end mt-2">
                    <input type="hidden" name="thesis_id" value="<?= $t['id'] ?>">
                    <div class="col-md-4">
                        <label class="form-label">Decision</label>
                        <select name="decision" class="form-select" required>
                            <option value="">Select Decision</option>
                            <option value="Approved">Approve</option>
                            <option value="Rejected">Reject</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Comments</label>
                        <textarea name="comments" class="form-control" placeholder="Comments"></textarea>
                    </div>
                    <div class="col-md-2">
                        <button name="decision_submit" class="btn btn-success w-100">Submit</button>
                    </div>
                </form>
                <?php endif; ?>

            </div>
        </div>
    <?php endwhile; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
