<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form {
  width: 300px;
  margin: 20px auto;
  padding: 20px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
}

label {
  font-weight: bold;
}

input, select {
  width: 100%;
  padding: 8px;
  margin: 6px 0;
  border: 1px solid #ccc;
  border-radius: 4px;
}

button {
  background: #4a90e2;
  color: white;
  border: none;
  padding: 10px;
  width: 100%;
  border-radius: 4px;
  cursor: pointer;
}

button:hover {
  background: #357ABD;
}

    </style>
</head>
<body>
    <?php
include 'db.php'; // database connection

$id = intval($_GET['id']); // get user ID from URL

// Fetch user details
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $role     = $_POST['role'];
    $status   = $_POST['status'];

    $sql = "UPDATE users SET username='$username', role='$role', status='$status' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Account updated successfully!";
    } else {
        echo "Error updating account: " . $conn->error;
    }
}
?>

<h2>Update Account</h2>
<form method="POST">
  <label>Username:</label><br>
  <input type="text" name="username" value="<?php echo $user['username']; ?>" required><br><br>

  <label>Role:</label><br>
  <select name="role">
    <option value="user" <?php if($user['role']=='user') echo 'selected'; ?>>User</option>
    <option value="manager" <?php if($user['role']=='manager') echo 'selected'; ?>>Manager</option>
    <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin</option>
  </select><br><br>

  <label>Status:</label><br>
  <select name="status">
    <option value="active" <?php if($user['status']=='active') echo 'selected'; ?>>Active</option>
    <option value="inactive" <?php if($user['status']=='inactive') echo 'selected'; ?>>Inactive</option>
  </select><br><br>

  <button type="submit">Update Account</button>
</form>

</body>
</html>