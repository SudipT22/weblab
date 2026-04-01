<?php
session_start();
if(!isset($_SESSION['admin_user'])){
    header("Location: login.php");
    exit();
}
include '../config/db.php';

$vehicles = ['Vehicle1','Vehicle2','Vehicle3','Vehicle4','Vehicle5'];

if(!isset($_GET['id'])){
    header("Location: view_requests.php");
    exit();
}

$id = intval($_GET['id']);

if(isset($_POST['assign'])){
    $vehicle = $_POST['vehicle'];
    $conn->query("UPDATE requests SET assigned_vehicle='$vehicle', status='In Progress' WHERE id=$id");
    header("Location: view_requests.php");
    exit();
}

// fetch request
$request = $conn->query("SELECT * FROM requests WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Assign Vehicle</title>
<link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
<div class="container">
    <div class="admin-form">
        <h2>Assign Vehicle to <?= htmlspecialchars($request['name']) ?></h2>
        <form method="POST">
            <label>Select Vehicle</label>
            <select name="vehicle" required>
                <option value="">-- Select Vehicle --</option>
                <?php foreach($vehicles as $v): 
                    $busy = $conn->query("SELECT * FROM requests WHERE assigned_vehicle='$v' AND status='In Progress'")->num_rows;
                    $disabled = $busy ? 'disabled' : '';
                ?>
                    <option value="<?= $v ?>" <?= $disabled ?>><?= $v ?> <?= $busy ? '(Busy)' : '' ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="assign" class="btn">Assign</button>
        </form>
    </div>
</div>
</body>
</html>