<?php
include 'db.php';
$id = intval($_GET['id']);
$sql = "UPDATE requests SET status='approved' WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    header("Location: manage_requests.php");
    exit;
} else {
    echo "❌ Error approving request: " . $conn->error;
}
?>
