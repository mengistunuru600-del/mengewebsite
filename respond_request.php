<?php
include 'db.php';
$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $response = $_POST['response'];
    $sql = "UPDATE requests SET response='$response' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Response sent successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
} else {
    $result = $conn->query("SELECT * FROM requests WHERE id=$id");
    $request = $result->fetch_assoc();
}
?>

<h2>Respond to Request</h2>
<form method="POST">
  <textarea name="response" placeholder="Write your response..." required></textarea><br><br>
  <button type="submit">Send Response</button>
</form>
