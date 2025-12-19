<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Thesis System</title>
</head>
<body>
<h3>Welcome, <?= $_SESSION['role'] ?></h3>
<a href="../logout.php">Logout</a>
<hr>
