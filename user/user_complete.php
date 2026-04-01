<?php
include '../config/db.php';

$id = $_POST['id'];

// User confirms
$conn->query("UPDATE requests SET user_completed=1 WHERE id=$id");

// Check both confirmations
$res = $conn->query("SELECT * FROM requests WHERE id=$id");
$row = $res->fetch_assoc();

if ($row['user_completed'] == 1 && $row['vehicle_completed'] == 1) {
    $conn->query("UPDATE requests SET status='Completed' WHERE id=$id");

    // Free vehicle
    $conn->query("UPDATE vehicles 
    SET status='Free' WHERE id={$row['vehicle_id']}");
}

header("Location: view_status.php");
?>