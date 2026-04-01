<?php
include '../config/db.php';

if(isset($_POST['submit'])) {
    // Escape input to avoid SQL errors
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $vehicles = intval($_POST['vehicles']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    // Insert request into database with default status 'Ordered'
    $sql = "INSERT INTO requests (name, phone, location, vehicles, notes, status) 
            VALUES ('$name', '$phone', '$location', $vehicles, '$notes', 'Ordered')";

    if($conn->query($sql)) {
        header("Location: view_status.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>