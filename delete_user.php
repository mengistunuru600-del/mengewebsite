<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM users WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "✅ User deleted successfully!";
        header("Location: manage_users.php");
        exit;
    } else {
        echo "❌ Error deleting user: " . $conn->error;
    }
}
?>
