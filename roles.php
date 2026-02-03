<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
  border-collapse: collapse;
  width: 80%;
  margin: 20px auto;
  background: #fff;
}

th, td {
  padding: 12px;
  text-align: center;
}

th {
  background: #4a90e2;
  color: white;
}

tr:nth-child(even) {
  background: #f4f4f9;
}

button {
  background: #28a745;
  color: white;
  border: none;
  padding: 6px 12px;
  border-radius: 4px;
  cursor: pointer;
}

button:hover {
  background: #218838;
}


    </style>
</head>
<body>
    <?php
include 'db.php'; // database connection
// Handle role update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id   = $_POST['id'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET role='$role' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "Role updated successfully!";
    } else {
        echo "Error updating role: " . $conn->error;
    }
}

// Fetch all users
$result = $conn->query("SELECT id, username, role, status FROM users");
?>

<h2>Assign Roles</h2>
<table border="1" cellpadding="10">
  <tr>
    <th>ID</th>
    <th>Username</th>
    <th>Current Role</th>
    <th>Status</th>
    <th>Change Role</th>
  </tr>

  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['username']; ?></td>
      <td><?php echo $row['role']; ?></td>
      <td><?php echo $row['status']; ?></td>
      <td>
        <form method="POST" style="display:inline;">
          <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
          <select name="role">
            <option value="user" <?php if($row['role']=='user') echo 'selected'; ?>>User</option>
            <option value="manager" <?php if($row['role']=='manager') echo 'selected'; ?>>Manager</option>
            <option value="admin" <?php if($row['role']=='admin') echo 'selected'; ?>>Admin</option>
          </select>
          <button type="submit">Update</button>
        </form>
      </td>
    </tr>
  <?php } ?>
</table>
</body>
</html>





