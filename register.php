<?php
include 'db.php';

if (isset($_POST['register'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $role  = $_POST['role'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $profile = $_FILES['profile_pic']['name'];
    $signature = $_FILES['signature']['name'];

    $profileName = time() . "_profile_" . $profile;
    $signatureName = time() . "_signature_" . $signature;

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered!";
    } else {
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], "uploads/profiles/" . $profileName);
        move_uploaded_file($_FILES['signature']['tmp_name'], "uploads/signatures/" . $signatureName);

        mysqli_query($conn, "
            INSERT INTO users (name, email, password, role, profile_pic, signature)
            VALUES ('$name', '$email', '$pass', '$role', '$profileName', '$signatureName')
        ");

        $success = "Registration successful! You can now <a href='login.php'>login</a>.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Thesis System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }
    .register-card {
        max-width: 450px;
        width: 100%;
        padding: 2rem;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
</style>
</head>
<body>

<div class="register-card">

    <h3 class="text-center mb-4">Register</h3>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="row g-3">

        <div class="col-12">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
        </div>

        <div class="col-12">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>

        <div class="col-12">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <div class="col-12">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="reviewer">Reviewer</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="col-12">
            <label class="form-label">Profile Picture</label>
            <input type="file" name="profile_pic" class="form-control" accept="image/*" required>
        </div>

        <div class="col-12">
            <label class="form-label">Signature Image</label>
            <input type="file" name="signature" class="form-control" accept="image/*" required>
        </div>

        <div class="col-12">
            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
        </div>

        <div class="col-12 text-center">
            <p class="mt-2">Already have an account? <a href="login.php">Login here</a></p>
        </div>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
