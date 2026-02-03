<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
  border-collapse: collapse;
  width: 90%;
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

a {
  margin: 0 5px;
  text-decoration: none;
  color: #28a745;
  font-weight: bold;
}

a:hover {
  color: #218838;
}

    </style>
</head>
<body>
    <?php
include 'db.php'; // database connection

// Handle Activate/Deactivate
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == 'activate') {
        $sql = "UPDATE users SET status='active' WHERE id=$id";
    } elseif ($action == 'deactivate') {
        $sql = "UPDATE users SET status='inactive' WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Account status updated!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch all users
$result = $conn->query("SELECT id, username, role, status FROM users");
?>

<h2>Manage Accounts</h2>
<table border="1" cellpadding="10">
  <tr>
    <th>ID</th>
    <th>Username</th>
    <th>Role</th>
    <th>Status</th>
    <th>Actions</th>
  </tr>

  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['username']; ?></td>
      <td><?php echo $row['role']; ?></td>
      <td><?php echo $row['status']; ?></td>
      <td>
        <!-- Activate/Deactivate -->
        <?php if($row['status'] == 'active') { ?>
          <a href="manage.php?action=deactivate&id=<?php echo $row['id']; ?>">Deactivate</a>
        <?php } else { ?>
          <a href="manage.php?action=activate&id=<?php echo $row['id']; ?>">Activate</a>
        <?php } ?>

        <!-- Update Account -->
        <a href="update.php?id=<?php echo $row['id']; ?>">Update</a>

        <!-- Change Password -->
        <a href="changepass.php?id=<?php echo $row['id']; ?>">Change Password</a>
         <!-- delete user  -->
        <a href="manage_user.php?id=<?php echo $row['id']; ?>">delete user</a>

      </td>
    </tr>
    <div>

      <a href="logout.php">logout</a>


    </div>
  <?php } ?>
</table>

</body>
</html>