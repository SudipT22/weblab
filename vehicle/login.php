<?php
session_start();
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $res = $conn->query("SELECT * FROM vehicles 
        WHERE username='$username' AND password='$password'");

    if ($res->num_rows > 0) {
        $data = $res->fetch_assoc();
        $_SESSION['vehicle_id'] = $data['id'];
        header("Location: dashboard.php");
    } else {
        echo "Invalid login";
    }
}
?>

<form method="POST">
    <input name="username" placeholder="Vehicle Username" required>
    <input name="password" type="password" required>
    <button type="submit">Login</button>
</form>