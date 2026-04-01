<?php
session_start();
if(!isset($_SESSION['admin_user'])){
    header("Location: login.php");
    exit();
}
include '../config/db.php';

if(!isset($_GET['id'])) header("Location: view_requests.php");
$id = intval($_GET['id']);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $location = $_POST['location'];
    $vehicles = $_POST['vehicles'];
    $status = $_POST['status'];

    $conn->query("UPDATE requests SET name='$name', location='$location', vehicles='$vehicles', status='$status' WHERE id=$id");
    header("Location: view_requests.php");
    exit();
}

$request = $conn->query("SELECT * FROM requests WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Request</title>
<link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
<div class="container">
    <div class="admin-form">
        <h2>Edit Request #<?= $id ?></h2>
        <form method="POST">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($request['name']) ?>" required>
            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($request['location']) ?>" required>
            <label>Number of Vehicles</label>
            <input type="number" name="vehicles" value="<?= $request['vehicles'] ?>" required>
            <label>Status</label>
            <select name="status" required>
                <option value="Ordered" <?= $request['status']=='Ordered'?'selected':'' ?>>Ordered</option>
                <option value="In Progress" <?= $request['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                <option value="Completed" <?= $request['status']=='Completed'?'selected':'' ?>>Completed</option>
            </select>
            <button type="submit" name="update" class="btn">Update</button>
        </form>
    </div>
</div>
</body>
</html>