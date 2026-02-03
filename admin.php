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
}
th, td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: center;
}
button, a {
  padding: 5px 10px;
  background: #007BFF;
  color: white;
  text-decoration: none;
  border-radius: 4px;
}
a:hover, button:hover {
  background: #0056b3;
}

    </style>
</head>
<body>
    <?php
include 'db.php';

if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE uploads SET status='Approved' WHERE id='$id'");
}
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    mysqli_query($conn, "UPDATE uploads SET status='Rejected' WHERE id='$id'");
}

$result = mysqli_query($conn, "SELECT * FROM uploads");

echo "<table border='1'>
<tr><th>User</th><th>File</th><th>Type</th><th>Status</th><th>Action</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['user_id']}</td>
            <td><a href='uploads/{$row['file_name']}' target='_blank'>{$row['file_name']}</a></td>
            <td>{$row['file_type']}</td>
            <td>{$row['status']}</td>
            <td>
                <a href='admin.php?approve={$row['id']}'>Approve</a> |
                <a href='admin.php?reject={$row['id']}'>Reject</a>
            </td>
          </tr>";
}
echo "</table>";
?>

</body>
</html>

