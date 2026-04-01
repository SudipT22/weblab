<?php
session_start();
if(!isset($_SESSION['admin_user'])){
    header("Location: login.php");
    exit();
}
include '../config/db.php';

$total_requests = $conn->query("SELECT COUNT(*) as count FROM requests")->fetch_assoc()['count'];
$inprogress_requests = $conn->query("SELECT COUNT(*) as count FROM requests WHERE status='In Progress'")->fetch_assoc()['count'];
$completed_requests = $conn->query("SELECT COUNT(*) as count FROM requests WHERE status='Completed'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
<div class="navbar">
    <h2>Admin Dashboard</h2>
    <div>
        <a href="view_requests.php">View Requests</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <div class="card">
        <h3>Total Requests</h3>
        <p><?= $total_requests ?></p>
    </div>
    <div class="card">
        <h3>In Progress</h3>
        <p><?= $inprogress_requests ?></p>
    </div>
    <div class="card">
        <h3>Completed</h3>
        <p><?= $completed_requests ?></p>
    </div>
</div>
</body>
</html>