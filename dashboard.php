<?php
session_start();
if ($_SESSION['role'] == 'student') {
    header("Location: student/upload_thesis.php");
}
if ($_SESSION['role'] == 'reviewer') {
    header("Location: reviewer/review.php");
}
if ($_SESSION['role'] == 'admin') {
    header("Location: admin/users.php");
}
?>