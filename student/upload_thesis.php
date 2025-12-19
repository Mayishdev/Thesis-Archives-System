<?php
session_start();
include '../db.php';
include '../includes/logger.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

$student_id = $_SESSION['user_id'];

if (isset($_POST['submit'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $abstract = mysqli_real_escape_string($conn, $_POST['abstract']);
    $keywords = mysqli_real_escape_string($conn, $_POST['keywords']);
    $adviser = mysqli_real_escape_string($conn, $_POST['adviser']);
    $department = $_POST['department'];

    mysqli_query($conn, "
        INSERT INTO thesis (user_id, title, abstract, keywords, adviser, department_id, status)
        VALUES ('$student_id', '$title', '$abstract', '$keywords', '$adviser', '$department', 'Pending')
    ");

    $thesis_id = mysqli_insert_id($conn);

    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $file = $_FILES['file']['name'];
        $file_tmp = $_FILES['file']['tmp_name'];
        $uniqueFile = time() . "_" . $file;

        move_uploaded_file($file_tmp, "../uploads/theses/".$uniqueFile);

        mysqli_query($conn, "
            INSERT INTO files (thesis_id, file_path)
            VALUES ('$thesis_id', '$uniqueFile')
        ");
    }

    logActivity($conn, $student_id, "Uploaded thesis ID $thesis_id");

    $success = "Thesis uploaded successfully! Status: Pending";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Thesis - Student Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Upload Thesis</h2>
        <a href="my_thesis.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" class="row g-3">

                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Thesis Title" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Abstract</label>
                    <textarea name="abstract" class="form-control" placeholder="Abstract" rows="4"></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Keywords</label>
                    <input type="text" name="keywords" class="form-control" placeholder="Keywords">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Adviser</label>
                    <input type="text" name="adviser" class="form-control" placeholder="Adviser" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Department</label>
                    <select name="department" class="form-select" required>
                        <option value="">Select Department</option>
                        <?php
                        $dept_query = mysqli_query($conn, "SELECT * FROM departments");
                        while($d = mysqli_fetch_assoc($dept_query)){
                            echo "<option value='{$d['id']}'>{$d['name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Upload File</label>
                    <input type="file" name="file" class="form-control" required>
                </div>

                <div class="col-12">
                    <button type="submit" name="submit" class="btn btn-primary w-100">Upload Thesis</button>
                </div>

            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
