<?php
include 'db.php';
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newpass = password_hash($_POST['newpass'], PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password='$newpass' WHERE id=$id";
    mysqli_query($conn, $sql);
    echo "Password updated!";
}
?>

<form method="POST">
  <input type="password" name="newpass" placeholder="New Password" required>
  <button type="submit">Change Password</button>
</form>
