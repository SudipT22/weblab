<?php
session_start();
if(!isset($_SESSION['admin_user'])){
    header("Location: login.php");
    exit();
}
include '../config/db.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM requests WHERE id=$id");
}
header("Location: view_requests.php");
exit();
?>