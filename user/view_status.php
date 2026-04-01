<?php
session_start();
include '../config/db.php';

// For demo/testing: show all requests; later filter by logged-in user
if(isset($_SESSION['user_name'])){
    $user_name = $_SESSION['user_name'];
    $result = $conn->query("SELECT * FROM requests WHERE name='$user_name' ORDER BY id DESC");
}else{
    $result = $conn->query("SELECT * FROM requests ORDER BY id DESC");
}

// Handle "Mark Completed" click
if(isset($_GET['complete_id'])){
    $id = intval($_GET['complete_id']);
    $conn->query("UPDATE requests SET status='Completed' WHERE id=$id");
    header("Location: view_status.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Garbage Requests</title>
    <link rel="stylesheet" href="../assets/userstatus.css">
</head>
<body>
    <div class="status-container">
        <h2>Your Garbage Collection Requests</h2>

        <?php if($result && $result->num_rows > 0): ?>
            <table class="status-table">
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
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['location']); ?></td>
                            <td><?= $row['vehicles']; ?></td>
                            <td>
                                <?php 
                                    $status = $row['status'];
                                    if($status == 'Ordered') echo '<span class="badge ordered">Ordered</span>';
                                    elseif($status == 'In Progress') echo '<span class="badge inprogress">In Progress</span>';
                                    elseif($status == 'Completed') echo '<span class="badge completed">Completed</span>';
                                    else echo '<span class="badge ordered">Ordered</span>';
                                ?>
                            </td>
                            <td><?= $row['assigned_vehicle'] ?? '-'; ?></td>
                            <td><?= date("d M Y, H:i", strtotime($row['request_time'])); ?></td>
                            <td>
                                <?php if($row['status'] != 'Completed'): ?>
                                    <a href="?complete_id=<?= $row['id']; ?>" class="btn-action">Mark Completed</a>
                                <?php else: ?>
                                    <a href="#" class="btn-action disabled" disabled>Completed</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center; margin-top:2rem;">No requests found.</p>
        <?php endif; ?>
    </div>
</body>
</html>