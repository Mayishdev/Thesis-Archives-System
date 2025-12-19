<?php
// 1️⃣ Start the session first
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2️⃣ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>