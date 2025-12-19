<?php
session_start();
include '../db.php';
include '../includes/auth.php';
include '../includes/logger.php';

if ($_SESSION['role'] != 'reviewer') {
    exit("Access denied");
}

$instructor_id = $_SESSION['user_id'];

if (isset($_POST['review_submit'])) {
    $thesis_id = $_POST['thesis_id'];
    $decision = $_POST['decision'];
    $comments = mysqli_real_escape_string($conn, $_POST['comments'] ?? '');

    mysqli_query($conn, "
        UPDATE thesis
        SET status='$decision'
        WHERE id='$thesis_id'
    ");

    logActivity($conn, $instructor_id, "Reviewed thesis ID $thesis_id. Decision: $decision. Comments: $comments");

    $success = "Thesis ID $thesis_id has been $decision.";
}

$theses = mysqli_query($conn, "
    SELECT thesis.*, users.name AS student_name, departments.name AS department_name, files.file_path
    FROM thesis
    JOIN users ON thesis.user_id = users.id
    LEFT JOIN departments ON thesis.department_id = departments.id
    LEFT JOIN files ON thesis.id = files.thesis_id
    WHERE thesis.status='Pending'
    ORDER BY thesis.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Panel - Review Theses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Instructor Review Panel</h2>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($theses) == 0): ?>
        <div class="alert alert-info">No theses pending review.</div>
    <?php else: ?>
        <div class="row">
            <?php while($t = mysqli_fetch_assoc($theses)): ?>
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($t['title']) ?></h5>
                            <p class="card-text"><b>Student:</b> <?= htmlspecialchars($t['student_name']) ?></p>
                            <p class="card-text"><b>Department:</b> <?= htmlspecialchars($t['department_name'] ?? 'N/A') ?></p>
                            <p class="card-text"><b>Abstract:</b> <?= htmlspecialchars($t['abstract']) ?></p>
                            <p class="card-text"><b>Keywords:</b> <?= htmlspecialchars($t['keywords']) ?></p>
                            <?php if(!empty($t['file_path'])): ?>
                                <a href="../uploads/theses/<?= htmlspecialchars($t['file_path']) ?>" target="_blank" class="btn btn-outline-primary btn-sm mb-2">📄 Download Thesis</a>
                            <?php else: ?>
                                <span class="text-danger d-block mb-2">No file uploaded</span>
                            <?php endif; ?>

                            <form method="POST" class="row g-2 align-items-end">
                                <input type="hidden" name="thesis_id" value="<?= $t['id'] ?>">
                                <div class="col-md-5">
                                    <label class="form-label">Decision</label>
                                    <select name="decision" class="form-select" required>
                                        <option value="">Select Decision</option>
                                        <option value="Approved">Approve</option>
                                        <option value="Rejected">Reject</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Comments</label>
                                    <textarea name="comments" class="form-control" placeholder="Comments" rows="1"></textarea>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" name="review_submit" class="btn btn-success w-100">Submit</button>
                                </div>
                            </form>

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
