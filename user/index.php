<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Garbage Collection</title>
    <link rel="stylesheet" href="../assets/userindex.css">
</head>
<body>
    <div class="form-container">
        <h2>Request Garbage Collection</h2>
        <form method="POST" action="submit_request.php">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Phone</label>
            <input type="text" name="phone" required>

            <label>Location</label>
            <input type="text" name="location" required>

            <label>Number of Vehicles</label>
            <input type="number" name="vehicles" required min="1">

            <label>Notes</label>
            <textarea name="notes" placeholder="Any additional information"></textarea>

            <button type="submit" name="submit">Submit Request</button>
        </form>
        <p style="text-align:center; margin-top:15px;">
            <a href="view_status.php" style="color:#f39c12; text-decoration:none;">View Your Requests</a>
        </p>
    </div>
</body>
</html>