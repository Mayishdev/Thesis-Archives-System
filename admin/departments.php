<?php
session_start();
include '../includes/auth.php';
include '../db.php';
include '../includes/logger.php';

if ($_SESSION['role'] != 'admin') exit("Access denied");

$admin_id = $_SESSION['user_id'];

if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    mysqli_query($conn,"INSERT INTO departments (name) VALUES ('$name')");
    logActivity($conn,$admin_id,"Added department $name");
    $success = "Department added successfully!";
}

$q = mysqli_query($conn,"SELECT * FROM departments");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Departments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">

    <h2 class="mb-4">Manage Departments</h2>

    <a href="users.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">Add New Department</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="name" class="form-control" placeholder="Department Name" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" name="add" class="btn btn-primary w-100">Add Department</button>
                </div>
            </form>
        </div>
    </div>

    <h3>Existing Departments</h3>
    <div class="list-group">
        <?php while($d=mysqli_fetch_assoc($q)): ?>
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <?= htmlspecialchars($d['name']) ?>
            </div>
        <?php endwhile; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
