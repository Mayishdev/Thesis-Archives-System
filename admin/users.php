<?php
include '../includes/auth.php';
include '../db.php';
include '../includes/logger.php';

if ($_SESSION['role'] != 'admin') exit("Access denied");

$admin_id = $_SESSION['user_id'];

if(isset($_POST['add_user'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $profile_pic = $_FILES['profile_pic']['name'] ? time().'_'.$_FILES['profile_pic']['name'] : 'default_profile.png';
    $signature = $_FILES['signature']['name'] ? time().'_'.$_FILES['signature']['name'] : 'default_signature.png';

    if($_FILES['profile_pic']['tmp_name']) move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../uploads/profiles/".$profile_pic);
    if($_FILES['signature']['tmp_name']) move_uploaded_file($_FILES['signature']['tmp_name'], "../uploads/signatures/".$signature);

    mysqli_query($conn,"INSERT INTO users (name,email,password,role,profile_pic,signature) VALUES ('$name','$email','$password','$role','$profile_pic','$signature')");
    logActivity($conn,$admin_id,"Added user $name ($role)");
    $success = "User added successfully!";
}

$users = mysqli_query($conn,"SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Admin Panel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="users.php">👤 Users</a></li>
                <li class="nav-item"><a class="nav-link" href="departments.php">🏢 Departments</a></li>
                <li class="nav-item"><a class="nav-link" href="programs.php">🎓 Programs</a></li>
                <li class="nav-item"><a class="nav-link" href="archives.php">📚 Archives</a></li>
                <li class="nav-item"><a class="nav-link" href="approve_theses.php">✅ Approve Thesis</a></li>
                <li class="nav-item"><a class="nav-link" href="logs.php">📝 Logs</a></li>
                <li class="nav-item"><a class="nav-link" href="backup.php">💾 Backup</a></li>
                <li class="nav-item"><a class="nav-link" href="restore.php">♻️ Restore</a></li>
            </ul>
            <a class="btn btn-outline-light" href="../logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container">

    <h2 class="mb-4">Manage Users</h2>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <h3>Existing Users</h3>
    <div class="row">
        <?php while($u=mysqli_fetch_assoc($users)): ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($u['name']) ?> (<?= $u['role'] ?>)</h5>
                    <p class="card-text"><?= $u['email'] ?></p>
                    <div class="d-flex gap-2">
                        <img src="../uploads/profiles/<?= $u['profile_pic'] ?>" class="img-thumbnail" width="50" height="50">
                        <img src="../uploads/signatures/<?= $u['signature'] ?>" class="img-thumbnail" width="50" height="30">
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
