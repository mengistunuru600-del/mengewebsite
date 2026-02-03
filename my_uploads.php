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
$user_id = 1; // Example: logged-in user ID
$result = mysqli_query($conn, "SELECT * FROM uploads WHERE user_id='$user_id'");

echo "<table border='1'>
<tr><th>File</th><th>Type</th><th>Status</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td><a href='uploads/{$row['file_name']}' target='_blank'>{$row['file_name']}</a></td>
            <td>{$row['file_type']}</td>
            <td>{$row['status']}</td>
          </tr>";
}
echo "</table>";
?>


</body>
</html>
