<?php
session_start();
if(!isset($_SESSION['admin_user'])){
    header("Location: login.php");
    exit();
}
include '../config/db.php';

$vehicles = ['Vehicle1','Vehicle2','Vehicle3','Vehicle4','Vehicle5'];

$result = $conn->query("SELECT * FROM requests ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Requests</title>
<link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
<div class="navbar">
    <h2>Admin Panel</h2>
    <div>
        <a href="index.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Location</th>
                <th>Vehicles</th>
                <th>Status</th>
                <th>Assigned Vehicle</th>
                <th>Request Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= $row['vehicles'] ?></td>
                    <td>
                        <?php 
                            $status = $row['status'];
                            if($status == 'Ordered') echo '<span class="badge ordered">Ordered</span>';
                            elseif($status == 'In Progress') echo '<span class="badge inprogress">In Progress</span>';
                            elseif($status == 'Completed') echo '<span class="badge completed">Completed</span>';
                        ?>
                    </td>
                    <td><?= $row['assigned_vehicle'] ?? '-' ?></td>
                    <td><?= date("d M Y, H:i", strtotime($row['request_time'])) ?></td>
                    <td>
                        <a class="btn-action" href="update.php?id=<?= $row['id'] ?>">Edit</a>
                        <a class="btn delete" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        <?php if($row['status']=='Ordered'): ?>
                            <a class="btn-action" href="assign.php?id=<?= $row['id'] ?>">Assign Vehicle</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>