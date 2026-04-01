<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['vehicle_id'])) {
    header("Location: login.php");
}

$vid = $_SESSION['vehicle_id'];

$result = $conn->query("SELECT * FROM requests 
WHERE vehicle_id=$vid AND status='In Progress'");
?>

<h2>Vehicle Dashboard</h2>

<?php while($row = $result->fetch_assoc()) { ?>
    <div>
        <p>Request ID: <?php echo $row['id']; ?></p>
        <p>Location: <?php echo $row['location']; ?></p>

        <form method="POST" action="complete.php">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button type="submit">Mark Completed</button>
        </form>
    </div>
<?php } ?>