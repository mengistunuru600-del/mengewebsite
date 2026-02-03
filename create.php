<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .ui{
            background: #353232;
            width: 300px;
            border:6px;
            height: 150px;
            text-align:center;
            margin-top:30px;
            margin-left:auto;
            margin-right:auto;
        }
        body{
              background-color: lightblue;

        }

    </style>
</head>
<body>
    <?php
include 'db.php'; // connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (username, password, role, status) VALUES ('$username', '$password', '$role', 'active')";
    if (mysqli_query($conn, $sql)) {
        echo "Account created successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<form method="POST">
 <section class="ui">
     <input type="text" name="username" placeholder="Username" required><p>
  <input type="password" name="password" placeholder="Password" required><p>
  <select name="role">
    <option value="user">User</option>
    <option value="manager">Manager</option>
    <option value="admin">Admin</option>
  </select><p>
  <button type="submit">Create Account</button>
 </section>
</form>
</body>
</html>
